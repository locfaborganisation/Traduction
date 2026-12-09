export default {
  extends: ['stylelint-config-standard-vue'],
  plugins: ['stylelint-declaration-strict-value'],
  rules: {
    'scale-unlimited/declaration-strict-value': [
      ['/color$/', 'background', 'fill', 'stroke', 'font-family', 'font-size', 'box-shadow', 'border-radius', 'z-index', '/^(margin|padding)/', 'gap', '/^border(-(top|bottom|left|right|inline|block))?(-(start|end))?$/', 'outline', 'opacity'],
      {
        ignoreValues: ['transparent', 'currentcolor', 'inherit', 'none', 'auto', '0', '1', '100%', 'normal', 'initial', 'unset', '/^var\\(--dj-[a-z0-9-]+\\)/', '/^calc\\(/', 'solid', 'dashed'],
        ignoreFunctions: true,
        disableFix: true,
      },
    ],
    'selector-class-pattern': null,
    'custom-property-pattern': null,
    'declaration-property-value-no-unknown': null,
    'media-feature-range-notation': 'context',
  },
  overrides: [
    { files: ['**/tokens.css'], rules: { 'scale-unlimited/declaration-strict-value': null } },
  ],
}
