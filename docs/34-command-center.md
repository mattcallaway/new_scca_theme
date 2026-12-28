# Meeting controls and homepage editing

**December 28, 2026 · [Phase 2.5 priority and timing plan](41-phase-2-5-priority-deadlines-and-discovery.md).** Proposed desk extension only. Add Due next and Organizing priorities to the existing Meetings view. The current release has no triage fields.

December 27, 2026 · Site Core 0.3.0-alpha.4 · staging candidate

## Update gomadr.com

Upload [the plugin ZIP](../dist/scca-site-core-0.3.0-alpha.4.zip) under Plugins → Add Plugin → Upload Plugin and replace the installed copy. Keep SCCA Action alpha.1.13 for the public pickers. The plugin uses the existing posts, relationships and settings. Installing it does not publish drafts or import content.

Open **SCCA → Command Center → Meetings**. Editors can also open the controls from **SCCA → Meetings**, including through the bulk menu. Quick Edit still changes standard WordPress fields. The WordPress publication date schedules a post. The meeting date tells the public when to attend.

## Try the existing December 28 demo

1. Look for **Test the pickers** at the top of the Command Center. A complete import includes 10 fictional meetings and 60 agenda items. If they are already there, skip importing. The old staging starter import is unrelated.
2. Choose **Activate demo**. Review the affected meetings, summaries, sources and tags. With the original drafts, expect 70 changes. Unchanged records are omitted. If the selection is unexpected, back out. Confirm at the bottom only if visitors may see the fictional data. This runs WordPress publishing hooks, so check outbound integrations first.
3. Open the site signed out. Check Cotati and Water together, then another jurisdiction and SMART. Check the activity hub. The four earliest marked active meetings should appear under upcoming decisions. The full dataset spans December 28, 2026 through January 1, 2027, Pacific time. Past dates are never moved automatically.
4. Choose **Return to drafts**, review and confirm to take the demo down. This resets recognized demo meetings to paused and unconfirmed, clears homepage marks, removes public item approvals and returns the records to draft. It retains the imported drafts, text, tag assignments, governing bodies and edition. This is a reset, not a restoration of earlier manual settings. The original importer may protect edited records from rollback.

The dedicated demo actions require both site URLs to use gomadr.com or www.gomadr.com, or loopback on a local WordPress installation. They cover all matching imported demo batches. The code checks the import journal, source keys, fictional markers and parent links. A title starting with DEMO alone does not qualify. Renamed or detached records may require manual review. Ordinary editorial controls remain available.

## Real weekly workflow

| Task | How to do it | Effect |
| --- | --- | --- |
| Find drafts | Choose Needs review, search a place, title or ISO date, then open the title | Check the actual agenda, date, time, location, governing body, public copy and any linked items. |
| Confirm the schedule | Choose Publish & activate | Publishes immediately, sets Scheduled and clears Pause. Previously approved items may reappear. New agenda drafts stay separate. |
| Feature a meeting | Choose Show on homepage | Adds it to the dated queue. Homepage count includes eligible overflow beyond four. Removing placement keeps hub eligibility. |
| Check issues | Expand Agenda, then Approve suggested tags | Adds reviewed slugs alongside existing tags. Open individual items to correct suggestions or manually assign tags. Review the proposed list before accepting. |
| Show summaries | Expand Agenda, then Publish agenda items to hubs | Publishes and approves all eligible linked items. Review the number, summary, why it matters, source and tags. To approve a subset, publish individual items in Agenda items and use Activity hubs for selective approval. |
| Withdraw | Hide agenda items from hubs, or Pause the meeting | Hiding removes summary approval. Pausing temporarily suppresses meeting listings and linked items while keeping approvals. Published direct URLs may still work. Use WordPress Draft to unpublish. |
| Reopen | Resume | Clears Pause on confirmed published meetings. Use Publish & activate for pending or draft meetings. |

For several meetings, check rows, choose an action and use **Review selected**. All on page selects up to 20 meetings. Check the skipped list. The confirmation affects every listed change. To narrow it, cancel and select fewer meetings. Private, password-protected, future-publication and editorially restricted records require separate attention. Confirm cancellations, changes and held meetings individually. Past meetings can supply historical activity even after leaving upcoming decisions.

If an issue picker is empty, check assigned tags on the agenda item itself. If a place is missing, check the meeting’s SCCA location or governing body jurisdiction. Use **SCCA → Activity hubs** for details. See [public selection rules](33-activity-hubs.md) and [weekly import](32-weekly-uploader.md).

## Proposed follow-up workflow after the versioned importer ships

1. Open Due next and clear safety exceptions. Check time-sensitive actions even if a writer suggested Monitor. Verify the official cutoff for each method separately.
2. Open Organizing priorities and assign unresolved 1s. Confirm or edit the proposed rating, next task, review time and completion target. Record deliberate overrides.
3. Preview the public selection and check the actual destination. A private rating alone never adds a homepage meeting, publishes an item or earns a public label.
4. Complete the review independently from the task. Set the next check when waiting. After the hearing, attach notes and outcomes to the same item and reassess any later appearance.
5. Review unassigned, unrated, overdue and awaiting-minutes counts across previous weeks. Use the [queue and sorting rules](41-phase-2-5-priority-deadlines-and-discovery.md#6-command-center-design-for-a-growing-archive) to find work outside the current edition.

## Other tabs

- **Homepage** groups the featured priority, content selections, order and administrator membership links. The save bar stays available when scrolling. Check the saved result before leaving.
- **Add & edit content** opens WordPress lists and editors.
- **Staging setup** isolates the old starter import for administrators. Known promotional prompts are moved to a disclosure when their markup matches. Warning and error notices stay visible.

## Engineering and verification

The review is read-only. Submission checks a nonce, editorial capabilities, per-record permissions, the shared importer lock and a signed plan rebuilt from current data. A changed plan requires a new review. Writes run sequentially. A server timeout or failed write may leave earlier changes in place. Refresh and review the remaining records. No transactional rollback or email suppression is provided. Test realistically sized imports against host timeout limits. The screen paginates output but still loads the editable meeting and item collection.

Local verification used WordPress 7.2 with SQLite and the packaged plugin on PHP 7.4.33 and 8.4.29. Each passed 15 [desk checks](../tests/check-desk.php), 32 companion checks, 25 organizing checks, 20 activity checks and homepage selection. Run the new suite only on a disposable local install with SCCA_DISPOSABLE=yes and pass the absolute wp-load.php path to the PHP script. It creates test records and can create terms.

A local Chromium editor session on PHP 7.4.33 reviewed, activated and reset 70 records, reached review via the standard bulk menu and saved homepage settings. Checked 390px phone and 1400–1440px desktop layouts for horizontal overflow. Site-specific plugin prompts, caching, actual mail hooks, production PHP and physical devices remain unverified. No remote installation or live publishing was performed.

ZIP SHA-256 · 6dc3d0f2d976deffdc4a447f2fbba906941c62eb383c717dffc3384440c3ed60

## December 28, 2026 · Phase 2.5 pilot checkpoint

[53](53-phase-2-5-live-source-review.md) contains the offline source-review queue, proposed unified staff lane, and next verification work. Distinguish evidence review from editorial/public approval; no production UI/RBAC changes.
