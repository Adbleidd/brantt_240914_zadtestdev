const defaultConfig = require("@wordpress/scripts/config/webpack.config");
const path = require("path");

module.exports = {
  ...defaultConfig,
  entry: {
    main: path.resolve(__dirname, "assets/js/index.js"),
    "latest-posts": path.resolve(
      __dirname,
      "assets/blocks/latest-posts/index.js"
    ),
  },
  output: {
    path: path.resolve(__dirname, "build"),
    filename: "[name].js",
  },
};
