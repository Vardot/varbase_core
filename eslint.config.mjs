// cspell:ignore gulpfile
// ESLint flat config (Drupal 12 core runs ESLint 10).
export default [
  {
    linterOptions: {
      reportUnusedDisableDirectives: 'off',
    },
  },
  {
    ignores: [
      'node_modules/**',
      'tests/**',
      '**/cucumber.js',
      '**/playwright.config.ts',
      '**/*.min.js',
      '**/gulpfile.js',
      '**/node_modules',
      '**/webpack.config.admin.js',
      '**/webpack.config.build.js',
      '**/webpack.config.dev.js',
      '**/webpack.config.js',
    ],
  },
  {
    files: ['**/*.js'],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: 'module',
    },
  },
];

