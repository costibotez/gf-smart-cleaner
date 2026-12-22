# Verification guide

## Automated checks

GitHub Actions checks PHP syntax and the standalone spam-engine regression cases across the supported PHP versions. Run locally with:

```bash
php tests/spam-engine-test.php
```

## Staging procedure (Gravity Forms required)

Use a disposable WordPress installation with a licensed Gravity Forms copy and fake entries. Do not test on real client lead data.

1. Install/activate the plugin. Create a form with name, email and long-text fields.
2. Submit legitimate English and non-Latin names, numeric references, and normal email addresses. Include known spam cases and explicitly blocked domains.
3. In Smart Spam Cleaner, select the test form and run Preview. Verify the listed candidates and reasons, including genuine blocked domains, subdomains, whitelist precedence and no incidental domain substring matches.
4. Execute a manual cleanup in recoverable Trash mode and verify the remaining entries. Restore a false-positive entry and verify its email is removed from the blocklist and whitelisted.
5. Enable submission-time spam blocking and repeat a legitimate and a known-spam submission.
6. Enable scheduled cleanup and run the scheduled event in staging. Verify it processes the selected forms only and that the activity log matches the results.
7. Keep permanent deletion disabled until verified independently with disposable data and a restorable backup.

The standalone tests use small WordPress stubs and cannot verify database, cron or Gravity Forms integration.
