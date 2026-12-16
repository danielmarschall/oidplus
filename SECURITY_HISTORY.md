# OIDplus Security History

This document provides an overview of known security vulnerabilities that have been identified and fixed in OIDplus.

It includes vulnerabilities discovered internally by the project maintainer as well as vulnerabilities reported by external security researchers.

Only specific, identified security vulnerabilities are listed here. General security improvements, preventive hardening measures, and routine security-related code changes are not included unless they address a concrete vulnerability.

## Security Issues

All CVSS scores and severity ratings in this table are estimates based on the information currently available and the linked fix commits; they have not been formally assessed and may differ depending on the affected deployment.

| Fixed on | Fixed in | CVSS 3.1 (estimated) | Vulnerability / Description | Discovered by | Fix commit | Security Advisory |
|---|---|---|---|---|---|---|
| 2020-03-06 | 2.0.0.213 | 7.5 (High) | Unauthenticated Arbitrary Local File Read | Daniel Marschall | [5bfe28d](https://github.com/danielmarschall/oidplus/commit/5bfe28d2e27ceb749a57b359f8081a604755df09) | — |
| 2020-10-21 | 2.0.0.446 | 5.3 (Medium) | System Registration: Live status exposed to unauthenticated visitors | Daniel Marschall | [14f7d53](https://github.com/danielmarschall/oidplus/commit/14f7d538900a2eb410f057acc913ff43be9375f9) | — |
| 2020-11-22 | 2.0.0.477 | 5.3 (Medium) | Resource Plugin: Unauthorized visitors could access redirect-entries that were supposed to be protected by the resource access control configuration. | Daniel Marschall | [9074d6c](https://github.com/danielmarschall/oidplus/commit/9074d6c1ac01490d6a1f8ff034e8e731ae798344) | — |
| 2021-05-16 | 2.0.0.575 | 5.3 (Medium) | JWT Blacklisting: Unauthenticated requests could invalidate automated administrator JWTs | Daniel Marschall | [b1fd62d](https://github.com/danielmarschall/oidplus/commit/b1fd62d366f1f101e01d12da11903199d639a684) | — |
| 2022-02-23 | 2.0.0.756 | 7.5 (High) | Nostalgia Plugin: Unauthenticated export of OID database information, including confidential objects | Daniel Marschall | [2a88c98](https://github.com/danielmarschall/oidplus/commit/2a88c98118fcf6318d4cf2b1bde6a4474a753cad) | — |
| 2023-05-17 | 2.0.0.1280 | 5.3 (Medium) | RDAP: Confidential OIDs and associated information could be extracted through GET requests | Daniel Marschall | [8a8fb9e](https://github.com/danielmarschall/oidplus/commit/8a8fb9e0daa591817311ee65c95761860dde8562) | — |
| 2026-12-16 | 2.0.3.4 | 5.3 (Medium) | Public Search: Confidential objects exposed through anonymous search requests | [@kta1kri](https://github.com/kta1kri) | [337a8ee](https://github.com/danielmarschall/oidplus/commit/337a8ee23f802a0b202adcbd7e3211b5e15077ec) | [GitHub Security Advisory](https://github.com/danielmarschall/oidplus/security/advisories/GHSA-mvfp-663v-934j) |

## CVSS 3.1 Vectors

The following vectors represent the estimated Base Score assessments above.

| Fixed version | CVSS 3.1 Vector |
|---|---|
| 2.0.0.213 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:N/A:N` |
| 2.0.0.446 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N` |
| 2.0.0.477 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N` |
| 2.0.0.575 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:N/I:N/A:L` |
| 2.0.0.756 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:N/A:N` |
| 2.0.0.1280 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N` |
| 2.0.3.4 | `CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N` |

## Notes

- "Fixed on" refers to the date the corresponding fix was committed or published, not necessarily the date the vulnerability was discovered.
- "Fixed in" identifies the version containing the fix. The earliest affected version has not necessarily been determined.
- CVSS scores and vectors are approximate historical assessments and may not reflect every possible deployment scenario.
- A dash (—) indicates that no separate GitHub Security Advisory was published for that issue.
- Security Advisory links are provided where available.
- Security vulnerabilities reported by external researchers are credited with their consent.

OIDplus is an open-source project maintained without a dedicated security budget. Security vulnerabilities are taken seriously, and responsible security research is greatly appreciated.
