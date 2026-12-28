# Signed-out checks | December 27, 2026

## Alpha.1.11 baseline

The staging package adds Tools → SCCA visitor preview for administrators only. It embeds the normal homepage in a Chromium credentialless frame. No custom user agent, query flag, cache bypass or alternate homepage template. Check for absence of both the logged-in class and admin bar and wait for visible content. A blank frame proves nothing. A public search snapshot previously showed an expired event. Direct visitor requests here showed the new SMART lead at every size.

| Frame width | Usable width | Horizontal overflow | Observation |
|---|---|---|---|
| 320 | 305 | None | Five Campaigns links opened. Both shortcuts appeared before the calendar. |
| 390 | 375 | None | Both shortcuts 44 px tall. |
| 880 | 865 | None | Participation below reporting and schedule. |
| 1050 | 1035 | None | Two-row header, 127 px tall. |
| 1440 | 1425 | None | All submenus briefly open at first paint. Header changed from 587 to 94 px. |

All five showed 25 primary links, one masthead, one footer and the 1024 px JPEG. The Support link loaded Donate in the signed-out frame with 27 inputs and two provider frames after initialization. No submission. These are desktop Chromium layout checks including mobile widths. They do not prove real phone behavior, delivery, third-party cookie support or parity across CDN locations.

## Alpha.1.12 retest

The first approach left the whole nested menu visible until menu.js ran. The new stylesheet limits uninitialized desktop panels to hover and focus, reserves control space and supplies a fragment link to open the menu on narrow screens. The JavaScript controls take over when ready. The earlier 1050 px breakpoint could not reliably hold nine top-level links and Donate. The compact header now applies below 1280 px. Screen sizes are iframe widths, with Chromium reserving 15 px for the scrollbar.

| Width | Body width = scroll width | Header height, excluding utility strip | Additional evidence |
|---|---|---|---|
| 320 | 305 | 85 | Logo, search, Donate and Menu fit one row. Enter opened Support and Escape closed it. |
| 390 | 375 | 85 | Same height before and after initialization. Search stayed inside the viewport. Donate opened a working form with 27 inputs. |
| 880 | 865 | 86 | Utility links and compact menu. |
| 1050 | 1035 | 86 | Previously 127. Single row with Donate. |
| 1440 | 1425 | 94 | Same height before and after initialization. Support panel stayed inside viewport. |

Authenticated WordPress Tools hosted the test only. On each measured homepage the separate visitor document lacked logged-in class, toolbar and administrator setup note. All showed a single header and footer, 25 primary links and the same dated lead. The 390 px Board route retained its biographies and fit the viewport. It contains three H1 elements in the order builder section, WordPress page title, builder section. Preserve all names and roles when reconciling heading levels. The 1440 px All meetings link reached the city and county calendar with eight event elements. No form submission, account change or transaction.

The 390 px screenshot capture timed out. The evidence is rendered DOM geometry, text and interaction checks. The two sampled heights are not a cumulative layout shift score. Test independent browsers, physical phones, disabled JavaScript, assistive technology, zoom and different caches separately. If the browser ignores the credentialless attribute and sends the admin session, discard that run.
