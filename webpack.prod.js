const path = require("path");
const MiniCssExtractPlugin = require("mini-css-extract-plugin");
const TerserPlugin = require("terser-webpack-plugin");
const common = require("./webpack.common");
const { merge } = require("webpack-merge");
const { CleanWebpackPlugin } = require("clean-webpack-plugin");
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');


module.exports = merge(common, {
  mode: "production",
  output: {
    path: path.resolve(__dirname, "public/dist/"), // Corrected path
    filename: "js/[name].min.js",
    assetModuleFilename: 'fonts/[name][ext]',  // Ensures fonts are output to `dist/fonts` without hash
  },
  optimization: {
    minimizer: [
      new TerserPlugin({
        extractComments: false,
      }),
      new CssMinimizerPlugin(),
    ],
  },
  plugins: [
    new MiniCssExtractPlugin({
      filename: "css/style.min.css",
    }),
    new CleanWebpackPlugin(),
  ],
  module: {
    rules: [
      {
        test: /\.(css|scss)$/, // Matches both .css and .scss files
        use: [
            MiniCssExtractPlugin.loader, // Extracts CSS into separate files
            "css-loader", // Resolves @import and url() in CSS files
            {
                loader: "sass-loader", // Compiles Sass to CSS
                options: {
                    sassOptions: {
                        verbose: true,
                        logLevel: 'silent',
                        quietDeps: true,
                    },
                },
            },
        ],
    },
      {
        test: /\.(woff|woff2|eot|ttf|otf)$/,  // Matches common font file types
        type: 'asset/resource',  // Use `asset/resource` for Webpack 5+ to copy files
        generator: {
          filename: 'fonts/[name][ext]',  // Outputs fonts in a `fonts` folder in `dist` without hash
        },
      },
    ],
  },
});
