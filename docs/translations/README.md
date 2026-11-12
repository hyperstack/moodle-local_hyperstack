# Translations for AMOS

Moodle plugins ship only `lang/en`. Other languages go through AMOS, Moodle's
translation site (https://lang.moodle.org), and reach sites in the language packs.

Each folder here holds `local_hyperstack.php` for one Moodle language:
ar, de, es, fr, ga, hi, it, ko, pt_br, ru, sw, ta, zh_cn. Terms follow the
Hyperstack Studio's own translations.

To contribute them: sign in to lang.moodle.org, open AMOS > Stage, import each
file for its language, then submit the stage as a contribution. Language pack
maintainers review it.

When `lang/en/local_hyperstack.php` changes, update these files too.

This folder is not part of the plugin zip (`/docs export-ignore` in
`.gitattributes`) and CI skips it (`IGNORE_PATHS: docs`).
