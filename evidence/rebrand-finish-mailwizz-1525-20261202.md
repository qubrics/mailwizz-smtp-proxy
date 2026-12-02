# MailWizz Qubrics rebrand verification

Issue [qubrics/qubrics#1525](https://github.com/qubrics/qubrics/issues/1525) covers B1–B5 and B10. The comparison point is `b6563f4`.

- The brand scan `git grep -n -i sendmux -- . ':!tests' ':!evidence' ':!CHANGELOG.md'` returned 67 matches. All are retained compatibility strings or internal identifiers, plus the approved Snap URL at `README.md:115`. The extension type, classes, webhook route, signature header, sending endpoint, Composer package and ZIP name were checked against the comparison commit.
- Both README logo SVGs match the canonical Qubrics horizontal assets byte for byte by theme and pass XML parsing. The updated Qubrics docs and app links returned HTTP 200. Registry readback confirmed the Qubrics packages named in the README.
- `composer test` passed 80 tests and 246 assertions on PHP 8.4. The focused send and webhook run passed 4 tests and 16 assertions. It reloaded a saved `sendmux-web-api` campaign server, sent through the existing endpoint and verified a signed bounce for a stored legacy server through the webhook controller, using the repository's fixtures.
- The new metadata test failed on the old extension description and passed all five assertions after the update. The new credential help test failed on the old mailbox help text and passed all four assertions after the update. PHP lint passed for all changed PHP files. Composer validation retained the baseline SPDX warning for `FSL-2.0`.
- The README went through independent Gate 0 critique, one humanize pass and a protected-term check. Operator approval is required on #1525 before merge.

The working Snap link stays until [#1536 publishes and switches it](https://github.com/qubrics/qubrics/issues/1536#issuecomment-7337855722). Compatibility was exercised with the repository's fixtures. A live MailWizz installation and a new release ZIP were outside this PR's verification.
