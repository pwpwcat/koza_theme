const TerserPlugin = require('terser-webpack-plugin');

module.exports = {
    entry: './js/common.js',
    output: {
      filename: './js/main.js'
    },
    module: {
      rules: [
        { test: /\.css$/, use: [ 'css-loader' ] },
      ]
    },
    optimization: {
      minimizer: [
        new TerserPlugin(),
      ]
    }
  }