const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

const config = {
	...defaultConfig,
	entry: {
		index: path.resolve( process.cwd(), 'src', 'index.tsx' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( process.cwd(), 'assets', 'js' ),
		publicPath: '/wp-content/plugins/plugin-boilerplate/assets/js/',
	},
	module: {
		...defaultConfig.module,
		rules: [
			...defaultConfig.module.rules,
			{
				test: /\.tsx?$/,
				use: {
					loader: 'babel-loader',
					options: {
						presets: [
							[ '@babel/preset-env' ],
							'@babel/preset-typescript',
							[ '@babel/preset-react', { runtime: 'automatic' } ],
						],
					},
				},
			},
		],
	},
	resolve: {
		...defaultConfig.resolve,
		alias: {
			'@': path.resolve( __dirname, 'src' ),
		},
		extensions: [ '.tsx', '.ts', '.jsx', '.js', '.json' ],
	},
};

module.exports = config;
