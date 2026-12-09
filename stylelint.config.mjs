/** @type {import('stylelint').Config} */
export default {
    extends: ['stylelint-config-standard', 'stylelint-config-recess-order'],
    ignoreFiles: ['public/build/**', 'vendor/**', 'node_modules/**'],
    overrides: [
        {
            files: ['**/*.vue'],
            customSyntax: 'postcss-html',
        },
    ],
    rules: {
        // Kebab-case or BEM (block__element--modifier). Prettier does not check names.
        'selector-class-pattern': [
            '^[a-z][a-z0-9]*(-[a-z0-9]+)*(__[a-z0-9]+(-[a-z0-9]+)*)?(--[a-z0-9]+(-[a-z0-9]+)*)?$',
            { message: 'Expected class to be kebab-case or BEM (block__element--modifier)' },
        ],
    },
};
