from playwright.sync_api import sync_playwright
import os
# Start the loopback site seeded with check-connected.php --leave-local.
# Never navigate to a public server or an external action destination.
if os.getenv('SCCA_DISPOSABLE') != 'yes':
    raise SystemExit('Requires a disposable local site')

base='http://127.0.0.1:8126/'
with sync_playwright() as w:
 b=w.chromium.launch(executable_path=os.getenv('SCCA_CHROME'),args=['--disable-gpu'])
 for js in [False,True]:
  t=b.new_page(java_script_enabled=js,viewport={'width':320,'height':920})
  t.set_default_timeout(4000)
  t.route('**/*',lambda r:r.continue_() if r.request.url.startswith(base) else r.abort())
  t.goto(base)
  assert t.locator('.sitting').count()==4
  if js:
   t.locator('#toggle').click()
   t.locator('button[aria-label="Meetings submenu"]').click()
   t.keyboard.press('Escape')
   assert t.locator('button[aria-label="Meetings submenu"]').get_attribute('aria-expanded')=='false'
   t.keyboard.press('Escape')
   assert t.locator('#toggle').get_attribute('aria-expanded')=='false'
  t.select_option('[name=scca_place]','petaluma');t.select_option('[name=scca_topic]','water')
  t.locator('.local-picker button').click()
  assert 'Water in Petaluma' in t.locator('#local-finder').inner_text() and 'Santa Rosa only' not in t.locator('body').inner_text()
  t.locator('.sitting h3 a').first.click()
  assert t.locator('.agenda-detail').count()==2 and 'SECRET_CANARY' not in t.content()
  t.go_back()
  assert t.locator('[name=scca_place]').input_value()=='petaluma'
  t.go_forward()
  assert '#agenda-' in t.url
  r=t.goto(base+'?scca_place=petaluma&scca_place=santa-rosa')
  assert t.locator('.sitting').count()==0 and 'unavailable' in t.locator('body').inner_text().lower()
  print('PASS script',js,'scope, item, history, malformed input',r.headers.get('cache-control'))
  t.goto(base+'?scca_hub=1')
  t.locator('a[href*="scca_slice=2"]').first.click()
  assert 'Page 2' in t.locator('body').inner_text()
  print('PASS hub page 2',js)
  t.close()
 b.close()
