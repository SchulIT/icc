<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'app' => [
        'path' => './assets/js/app.js',
        'entrypoint' => true,
    ],
    'appointments' => [
        'path' => './assets/js/appointments.js',
        'entrypoint' => true,
    ],
    'autocomplete' => [
        'path' => './assets/js/autocomplete.js',
        'entrypoint' => true,
    ],
    'book' => [
        'path' => './assets/js/book.js',
        'entrypoint' => true,
    ],
    'book-schild-lernabschnittsdaten' => [
        'path' => './assets/js/book-schild-lernabschnittsdaten.js',
        'entrypoint' => true,
    ],
    'chat' => [
        'path' => './assets/js/chat.js',
        'entrypoint' => true,
    ],
    'checklist' => [
        'path' => './assets/js/checklist.js',
        'entrypoint' => true,
    ],
    'close-confirm' => [
        'path' => './assets/js/close-confirm.js',
        'entrypoint' => true,
    ],
    'collection' => [
        'path' => './assets/js/collection.js',
        'entrypoint' => true,
    ],
    'display' => [
        'path' => './assets/js/display.js',
        'entrypoint' => true,
    ],
    'editor' => [
        'path' => './assets/js/editor.js',
        'entrypoint' => true,
    ],
    'entry' => [
        'path' => './assets/js/entry.js',
        'entrypoint' => true,
    ],
    'export-book' => [
        'path' => './assets/js/export-book.js',
        'entrypoint' => true,
    ],
    'gradebook' => [
        'path' => './assets/js/gradebook.js',
        'entrypoint' => true,
    ],
    'gradebook-schild-leistungsdaten' => [
        'path' => './assets/js/gradebook-schild-leistungsdaten.js',
        'entrypoint' => true,
    ],
    'message-downloads' => [
        'path' => './assets/js/message-downloads.js',
        'entrypoint' => true,
    ],
    'modal' => [
        'path' => './assets/js/modal.js',
        'entrypoint' => true,
    ],
    'parents_day' => [
        'path' => './assets/js/parents_day.js',
        'entrypoint' => true,
    ],
    'picker' => [
        'path' => './assets/js/picker.js',
        'entrypoint' => true,
    ],
    'tuition-choice-filter' => [
        'path' => './assets/js/tuition-choice-filter.js',
        'entrypoint' => true,
    ],
    'zipper' => [
        'path' => './assets/js/zipper.js',
        'entrypoint' => true,
    ],
    'bootstrap' => [
        'version' => '5.3.9',
    ],
    '@popperjs/core' => [
        'version' => '2.11.8',
    ],
    'bootstrap/dist/css/bootstrap.min.css' => [
        'version' => '5.3.9',
        'type' => 'css',
    ],
    'choices.js' => [
        'version' => '11.2.4',
    ],
    '@fortawesome/fontawesome-free/css/all.css' => [
        'version' => '7.3.1',
        'type' => 'css',
    ],
    'es-toolkit/compat' => [
        'version' => '1.52.0',
    ],
    'color-parse' => [
        'version' => '2.0.2',
    ],
    'color-convert' => [
        'version' => '3.1.0',
    ],
    'vanilla-colorful/lib/entrypoints/hex' => [
        'version' => '0.7.2',
    ],
    'blurhash' => [
        'version' => '2.0.5',
    ],
    'fuzzysort' => [
        'version' => '3.1.0',
    ],
    'unified' => [
        'version' => '11.0.5',
    ],
    'remark-gfm' => [
        'version' => '4.0.1',
    ],
    'remark-parse' => [
        'version' => '11.0.0',
    ],
    'remark-rehype' => [
        'version' => '11.1.2',
    ],
    'remark-breaks' => [
        'version' => '4.0.0',
    ],
    'rehype-dom-stringify' => [
        'version' => '4.0.2',
    ],
    'unist-util-visit' => [
        'version' => '5.0.0',
    ],
    'hast-util-to-html' => [
        'version' => '9.0.5',
    ],
    'hast-util-from-dom' => [
        'version' => '5.0.1',
    ],
    'rehype-remark' => [
        'version' => '10.0.1',
    ],
    'remark-stringify' => [
        'version' => '11.0.0',
    ],
    'hastscript' => [
        'version' => '9.0.1',
    ],
    'color-name' => [
        'version' => '2.0.0',
    ],
    'bail' => [
        'version' => '2.0.2',
    ],
    'extend' => [
        'version' => '3.0.2',
    ],
    'devlop' => [
        'version' => '1.1.0',
    ],
    'is-plain-obj' => [
        'version' => '4.1.0',
    ],
    'trough' => [
        'version' => '2.2.0',
    ],
    'vfile' => [
        'version' => '6.0.1',
    ],
    'mdast-util-gfm' => [
        'version' => '3.1.0',
    ],
    'micromark-extension-gfm' => [
        'version' => '3.0.0',
    ],
    'mdast-util-from-markdown' => [
        'version' => '2.0.0',
    ],
    'mdast-util-to-hast' => [
        'version' => '13.2.0',
    ],
    'mdast-util-newline-to-break' => [
        'version' => '2.0.0',
    ],
    'hast-util-to-dom' => [
        'version' => '4.0.0',
    ],
    'unist-util-visit-parents' => [
        'version' => '6.0.1',
    ],
    'html-void-elements' => [
        'version' => '3.0.0',
    ],
    'property-information' => [
        'version' => '7.0.0',
    ],
    'zwitch' => [
        'version' => '2.0.4',
    ],
    'stringify-entities' => [
        'version' => '4.0.4',
    ],
    'ccount' => [
        'version' => '2.0.1',
    ],
    'comma-separated-tokens' => [
        'version' => '2.0.3',
    ],
    'space-separated-tokens' => [
        'version' => '2.0.2',
    ],
    'hast-util-whitespace' => [
        'version' => '3.0.0',
    ],
    'web-namespaces' => [
        'version' => '2.0.1',
    ],
    'hast-util-to-mdast' => [
        'version' => '10.1.2',
    ],
    'mdast-util-to-markdown' => [
        'version' => '2.1.0',
    ],
    'hast-util-parse-selector' => [
        'version' => '4.0.0',
    ],
    'vfile-message' => [
        'version' => '4.0.2',
    ],
    'vfile/do-not-use-conditional-minpath' => [
        'version' => '6.0.1',
    ],
    'vfile/do-not-use-conditional-minproc' => [
        'version' => '6.0.1',
    ],
    'vfile/do-not-use-conditional-minurl' => [
        'version' => '6.0.1',
    ],
    'mdast-util-gfm-autolink-literal' => [
        'version' => '2.0.1',
    ],
    'mdast-util-gfm-footnote' => [
        'version' => '2.1.0',
    ],
    'mdast-util-gfm-strikethrough' => [
        'version' => '2.0.0',
    ],
    'mdast-util-gfm-table' => [
        'version' => '2.0.0',
    ],
    'mdast-util-gfm-task-list-item' => [
        'version' => '2.0.0',
    ],
    'micromark-util-combine-extensions' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-autolink-literal' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-footnote' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-strikethrough' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-table' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-tagfilter' => [
        'version' => '2.0.0',
    ],
    'micromark-extension-gfm-task-list-item' => [
        'version' => '2.0.1',
    ],
    'mdast-util-to-string' => [
        'version' => '4.0.0',
    ],
    'micromark' => [
        'version' => '4.0.0',
    ],
    'micromark-util-decode-numeric-character-reference' => [
        'version' => '2.0.0',
    ],
    'micromark-util-decode-string' => [
        'version' => '2.0.0',
    ],
    'micromark-util-normalize-identifier' => [
        'version' => '2.0.0',
    ],
    'decode-named-character-reference' => [
        'version' => '1.0.2',
    ],
    'unist-util-stringify-position' => [
        'version' => '4.0.0',
    ],
    'micromark-util-sanitize-uri' => [
        'version' => '2.0.0',
    ],
    'unist-util-position' => [
        'version' => '5.0.0',
    ],
    'trim-lines' => [
        'version' => '3.0.1',
    ],
    '@ungap/structured-clone' => [
        'version' => '1.3.0',
    ],
    'mdast-util-find-and-replace' => [
        'version' => '3.0.0',
    ],
    'unist-util-is' => [
        'version' => '6.0.0',
    ],
    'unist-util-visit-parents/do-not-use-color' => [
        'version' => '6.0.1',
    ],
    'character-entities-legacy' => [
        'version' => '3.0.0',
    ],
    'character-entities-html4' => [
        'version' => '2.1.0',
    ],
    'rehype-minify-whitespace' => [
        'version' => '6.0.2',
    ],
    'hast-util-to-text' => [
        'version' => '4.0.2',
    ],
    'trim-trailing-lines' => [
        'version' => '2.1.0',
    ],
    'hast-util-phrasing' => [
        'version' => '3.0.1',
    ],
    'mdast-util-phrasing' => [
        'version' => '4.0.0',
    ],
    'longest-streak' => [
        'version' => '3.1.0',
    ],
    'micromark-util-character' => [
        'version' => '2.0.0',
    ],
    'markdown-table' => [
        'version' => '3.0.3',
    ],
    'micromark-util-chunked' => [
        'version' => '2.0.0',
    ],
    'micromark-core-commonmark' => [
        'version' => '2.0.0',
    ],
    'micromark-factory-space' => [
        'version' => '2.0.0',
    ],
    'micromark-util-classify-character' => [
        'version' => '2.0.0',
    ],
    'micromark-util-resolve-all' => [
        'version' => '2.0.0',
    ],
    'micromark-util-encode' => [
        'version' => '2.0.0',
    ],
    'micromark-util-subtokenize' => [
        'version' => '2.0.0',
    ],
    'escape-string-regexp' => [
        'version' => '5.0.0',
    ],
    'hast-util-minify-whitespace' => [
        'version' => '1.0.1',
    ],
    'unist-util-find-after' => [
        'version' => '5.0.0',
    ],
    'hast-util-is-element' => [
        'version' => '3.0.0',
    ],
    'hast-util-embedded' => [
        'version' => '3.0.0',
    ],
    'hast-util-has-property' => [
        'version' => '3.0.0',
    ],
    'hast-util-is-body-ok-link' => [
        'version' => '3.0.0',
    ],
    'micromark-factory-destination' => [
        'version' => '2.0.0',
    ],
    'micromark-factory-label' => [
        'version' => '2.0.0',
    ],
    'micromark-factory-title' => [
        'version' => '2.0.0',
    ],
    'micromark-factory-whitespace' => [
        'version' => '2.0.0',
    ],
    'micromark-util-html-tag-name' => [
        'version' => '2.0.0',
    ],
    'tom-select' => [
        'version' => '2.7.0',
    ],
    '@orchidjs/sifter' => [
        'version' => '1.1.0',
    ],
    '@orchidjs/unicode-variants' => [
        'version' => '1.2.2',
    ],
    'tom-select/dist/css/tom-select.default.min.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'xlsx-populate' => [
        'version' => '1.21.0',
    ],
    'jszip' => [
        'version' => '3.10.2',
    ],
    'lodash' => [
        'version' => '4.17.15',
    ],
    'cfb' => [
        'version' => '1.1.3',
    ],
    'sax' => [
        'version' => '1.2.4',
    ],
    'set-immediate-shim' => [
        'version' => '1.0.1',
    ],
    'lie' => [
        'version' => '3.3.0',
    ],
    'pako' => [
        'version' => '2.1.0',
    ],
    'immediate' => [
        'version' => '3.0.6',
    ],
    'jspdf' => [
        'version' => '4.2.1',
    ],
    'jspdf-autotable' => [
        'version' => '5.0.9',
    ],
    '@babel/runtime/helpers/typeof' => [
        'version' => '7.29.2',
    ],
    'fflate' => [
        'version' => '0.8.2',
    ],
    '@babel/runtime/helpers/slicedToArray' => [
        'version' => '7.29.2',
    ],
    'fast-png' => [
        'version' => '6.4.0',
    ],
    'iobuffer' => [
        'version' => '5.4.0',
    ],
    'papaparse' => [
        'version' => '5.7.1',
    ],
    'vue-axios' => [
        'version' => '3.6.0',
    ],
    'axios' => [
        'version' => '1.21.1',
    ],
    'clipboard' => [
        'version' => '2.0.11',
    ],
    'uuid' => [
        'version' => '14.0.3',
    ],
    'simple-datatables' => [
        'version' => '10.3.0',
    ],
    'simple-datatables/dist/style.min.css' => [
        'version' => '10.3.0',
        'type' => 'css',
    ],
    'file-saver' => [
        'version' => '2.0.5',
    ],
    'ckeditor5/translations/de.js' => [
        'version' => '49.1.0',
    ],
    'ckeditor5/dist/ckeditor5.min.css' => [
        'version' => '49.1.0',
        'type' => 'css',
    ],
    'easy-web-crypto' => [
        'version' => '2.0.0',
    ],
    'jszip-utils' => [
        'version' => '0.1.0',
    ],
    'dropzone' => [
        'version' => '6.3.5',
    ],
    'vanilla-picker' => [
        'version' => '2.12.3',
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    'tom-select/dist/css/tom-select.default.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.bootstrap4.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.bootstrap5.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.bootstrap5.min.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'choices.js/public/assets/styles/base.min.css' => [
        'version' => '11.2.4',
        'type' => 'css',
    ],
    'choices.js/public/assets/styles/choices.min.css' => [
        'version' => '11.2.4',
        'type' => 'css',
    ],
    'ckeditor5' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-ui' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-adapter-ckfinder' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-alignment' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-autoformat' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-autosave' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-basic-styles' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-block-quote' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-bookmark' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-ckbox' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-ckfinder' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-clipboard' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-cloud-services' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-code-block' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-core' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-easy-image' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-editor-balloon' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-editor-classic' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-editor-decoupled' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-editor-inline' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-editor-multi-root' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-emoji' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-engine' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-enter' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-essentials' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-find-and-replace' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-font' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-fullscreen' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-heading' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-highlight' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-horizontal-line' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-html-embed' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-html-support' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-icons' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-image' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-indent' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-language' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-link' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-list' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-markdown-gfm' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-media-embed' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-mention' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-minimap' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-page-break' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-paragraph' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-paste-from-office' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-remove-format' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-restricted-editing' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-select-all' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-show-blocks' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-source-editing' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-special-characters' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-style' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-table' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-typing' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-undo' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-upload' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-utils' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-widget' => [
        'version' => '49.1.0',
    ],
    '@ckeditor/ckeditor5-word-count' => [
        'version' => '49.1.0',
    ],
    'bazinga-translator' => [
        'version' => '8.0.0',
    ],
    'tslib' => [
        'version' => '2.8.1',
    ],
    '@formatjs/fast-memoize' => [
        'version' => '2.2.7',
    ],
    '@formatjs/icu-messageformat-parser' => [
        'version' => '2.11.4',
    ],
    '@formatjs/icu-skeleton-parser' => [
        'version' => '1.8.16',
    ],
    'intl-messageformat' => [
        'version' => '10.7.18',
    ],
    'preact' => [
        'version' => '10.29.8',
    ],
    'preact/compat' => [
        'version' => '10.29.8',
    ],
    'preact/hooks' => [
        'version' => '10.29.8',
    ],
    'fullcalendar' => [
        'version' => '7.1.5',
    ],
    'preact/jsx-runtime' => [
        'version' => '10.29.8',
    ],
    'preact/compat/client' => [
        'version' => '10.29.8',
    ],
    '@full-ui/headless-calendar' => [
        'version' => '7.1.5',
    ],
    'fullcalendar/skeleton.min.css' => [
        'version' => '7.1.5',
        'type' => 'css',
    ],
    'temporal-polyfill/fns/ZonedDateTime' => [
        'version' => '1.0.8',
    ],
    'temporal-polyfill/fns/PlainDateTime' => [
        'version' => '1.0.8',
    ],
    'temporal-polyfill/fns/Instant' => [
        'version' => '1.0.8',
    ],
    'temporal-utils' => [
        'version' => '1.0.4',
    ],
    'temporal-utils/protected' => [
        'version' => '1.0.4',
    ],
    'temporal-utils/protected-error-messages' => [
        'version' => '1.0.4',
    ],
    '@fullcalendar/bootstrap5' => [
        'version' => '7.1.5',
    ],
    '@fullcalendar/bootstrap5/theme.min.css' => [
        'version' => '7.1.5',
        'type' => 'css',
    ],
    '@fullcalendar/bootstrap5/theme.css' => [
        'version' => '7.1.5',
        'type' => 'css',
    ],
    'fullcalendar/locales/de' => [
        'version' => '7.1.5',
    ],
    'fullcalendar/daygrid' => [
        'version' => '7.1.5',
    ],
    'fullcalendar/timegrid' => [
        'version' => '7.1.5',
    ],
    'fullcalendar/list' => [
        'version' => '7.1.5',
    ],
    'fullcalendar/interaction' => [
        'version' => '7.1.5',
    ],
    'vue/dist/vue.esm-browser.prod' => [
        'version' => '3.5.46',
    ],
];
