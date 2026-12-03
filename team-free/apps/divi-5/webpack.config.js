const path = require('path');
const { createRequire } = require('module');

const PLUGIN_ROOT = path.resolve(__dirname, '../..');

// Resolve every build tool from the plugin root's lockfile, never from a stale
// apps/divi-5/node_modules left over from when this folder had its own package.json —
// two toolchains on two machines is what made dist/divi5 churn on every build.
const rootRequire = createRequire(path.join(PLUGIN_ROOT, 'package.json'));
const CopyPlugin = rootRequire('copy-webpack-plugin');

// Fixed targets, not a usage query like '> 5%': a usage query re-resolves whenever
// caniuse-lite updates, which changes the bundle without any source change.
const BROWSER_TARGETS = { chrome: '100', edge: '100', firefox: '100', safari: '16.3' };

/**
 * Divi 5 module bundle.
 *
 * Built by its own webpack config rather than the wp-scripts default: Divi's visual
 * builder hands React and every `window.divi.*` package in on the global scope, so the
 * bundle must NOT carry its own copy of them, and the build has to sit next to a
 * module.json that Divi reads from PHP.
 */
module.exports = {
	mode: 'production',

	context: __dirname,

	entry: './src/index.jsx',

	// Pins webpack's own runtime syntax so it does not follow a browserslist config.
	target: ['web', 'es2020'],

	// Divi provides React on the global scope; bundling a second copy breaks
	// hooks in the visual builder.
	externals: {
		react: 'React',
	},

	module: {
		rules: [
			{
				test: /\.jsx?$/,
				exclude: /node_modules/,
				use: {
					loader: rootRequire.resolve('babel-loader'),
					options: {
						babelrc: false,
						configFile: false,
						presets: [
							[
								rootRequire.resolve('@babel/preset-env'),
								{
									modules: false,
									targets: BROWSER_TARGETS,
									ignoreBrowserslistConfig: true,
								},
							],
							rootRequire.resolve('@babel/preset-react'),
						],
					},
				},
			},
		],
	},

	resolve: {
		extensions: ['.js', '.jsx'],
	},

	// module.json is read by PHP (ModuleRegistration) as well as imported by the
	// bundle, so it has to exist as a file next to the script.
	plugins: [
		new CopyPlugin({
			patterns: [{ from: 'src/module.json', to: 'module.json' }],
		}),
	],

	output: {
		filename: 'sptp-divi5-team.js',
		path: path.join(PLUGIN_ROOT, 'dist/divi5'),
	},
};
