"""Optional local Chromium UI smoke test, no source or WordPress requests."""
import json
import os
from pathlib import Path
from tempfile import TemporaryDirectory
from playwright.sync_api import sync_playwright
from review_workbench import render

ROOT=Path(__file__).resolve().parent


def run():
    data=json.loads((ROOT/"pilot-observations.json").read_text())
    with TemporaryDirectory() as directory, sync_playwright() as p:
        path=Path(directory)/"pilot.html"
        path.write_text(render(data))
        args={"headless": True}
        if os.environ.get("CHROMIUM"):
            args["executable_path"]=os.environ["CHROMIUM"]
        browser=p.chromium.launch(**args)
        for width in (390,1440):
            page=browser.new_page(viewport={"width":width,"height":900})
            errors=[]
            public_requests=[]
            page.on("pageerror", lambda err: errors.append(str(err)))
            page.on("request",lambda req: public_requests.append(req.url) if req.url.startswith("http") else None)
            page.goto(path.as_uri())
            assert page.locator(".task").count()==16
            assert page.locator(".coverage").count()==4
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth")
            page.select_option("#source","sonoma-county")
            assert page.locator(".task").count()==9
            page.select_option("#kind","verify_source")
            assert page.locator(".task").count()==5
            first=page.locator(".task").first
            first.locator("summary").focus()
            page.keyboard.press("Enter")
            assert first.locator("details").evaluate("(e)=>e.open")
            first.locator("textarea").fill("QA synthetic note, not actual editorial review")
            first.locator("input[type=date]").fill("2027-01-05")
            first.get_by_role("button",name="Record temporary review").click()
            assert "16 unresolved" in page.locator("#count").inner_text()
            page.select_option("#state","defer")
            assert page.locator(".task").count()==1
            first=page.locator(".task").first
            first.locator("summary").click()
            first.locator("form select").select_option("evidence reviewed")
            first.get_by_role("button",name="Record temporary review").click()
            assert page.locator(".task").count()==0
            page.select_option("#state","evidence reviewed")
            assert page.locator(".task").count()==1
            assert "15 unresolved" in page.locator("#count").inner_text()
            page.get_by_role("button",name="Show receipt JSON").click()
            receipt=json.loads(page.locator("#output").inner_text())
            assert receipt["publication_authorized"] is False
            assert receipt["receipts"][0]["publication_authorized"] is False
            assert receipt["receipts"][0]["disposition"]=="evidence reviewed"
            assert "revision" in receipt["receipts"][0]
            page.reload()
            assert "16 unresolved" in page.locator("#count").inner_text()
            assert page.locator("#output").inner_text()==""
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth")
            assert not errors, errors
            assert not public_requests,public_requests
            if os.environ.get("PILOT_SCREENSHOTS"):
                page.screenshot(path=f'/tmp/pilot-review-{width}.png')
            print(f"PASS {width}px: coverage, filters, keyboard, deferral, review receipt, empty state, refresh, no overflow, no external request")
            page.close()
        browser.close()


if __name__=="__main__":
    run()
