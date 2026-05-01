const HtmlWebpackPlugin = require("html-webpack-plugin");
const webpack = require("webpack");
const CopyPlugin = require("copy-webpack-plugin");
const WriteFilePlugin = require("write-file-webpack-plugin");

module.exports = {
  entry: { main: "./resources/js/script.js", vendor: "./resources/js/vendor.js" },
  performance: {
    maxEntrypointSize: 5120000,
    maxAssetSize: 5120000,
  },
  plugins: [
    new WriteFilePlugin(),
    new CopyPlugin({
      patterns: [
        {
          from: "./resources/img",
          to: "img/[path]/[name][ext]",
          noErrorOnMissing: true,
        },
        {
          from: "./resources/videos",
          to: "videos/[path]/[name][ext]",
          noErrorOnMissing: true,
        },
        {
          from: "./resources/fonts",
          to: "fonts/[path]/[name][ext]",
          noErrorOnMissing: true,
        },
        {
          from: "./resources/favicon",
          to: "favicon/[path]/[name][ext]",
          noErrorOnMissing: true,
        },
      ],
    }),
  ],
  module: {
    rules: [
      {
        test: /\.html$/,
        use: "html-loader",
      },
      {
        test: /\.(svg|png|jpg|gif|webp|jpeg)$/,
        type: "asset/resource",
        generator: {
          filename: (name) => {
            /**
             * @description Remove first & last item from ${path} array.
             * @example
             *      Orginal Path: 'src/images/avatar/image.jpg'
             *      Changed To: 'images/avatar'
             */
            const path = name.filename.split("/").slice(1, -1).join("/");
            return `${path}/[name][ext]`;
          },
        },
      },
    ],
  },
};
