const common = require("./webpack.common");
const { merge } = require("webpack-merge");

module.exports = merge(common, {
    mode: "development",
    module: {
      rules: [
        {
            test: /\.(css|scss)$/, // Matches both .css and .scss files
            use: [
                "style-loader", // Injects styles into the DOM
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
    ],
    },
});
