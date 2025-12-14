module.exports = () => {
  console.log('PostCSS text-size-adjust plugin loaded');
  return {
    postcssPlugin: 'postcss-text-size-adjust',
    Once(root) {
      root.walkRules((rule) => {
        // Check for any rule that contains -webkit-text-size-adjust
        let hasWebkitTextSizeAdjust = false;
        let textSizeAdjustValue = null;
        
        rule.walkDecls('-webkit-text-size-adjust', (decl) => {
          hasWebkitTextSizeAdjust = true;
          textSizeAdjustValue = decl.value;
        });
        
        if (hasWebkitTextSizeAdjust && textSizeAdjustValue) {
          // Check if text-size-adjust already exists
          let hasTextSizeAdjust = false;
          rule.walkDecls('text-size-adjust', (decl) => {
            hasTextSizeAdjust = true;
          });
          
          // Add text-size-adjust if it doesn't exist
          if (!hasTextSizeAdjust) {
            rule.append({
              prop: 'text-size-adjust',
              value: textSizeAdjustValue
            });
          }
        }
      });
    }
  };
};
module.exports.postcss = true;