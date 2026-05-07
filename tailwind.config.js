module.exports = {
	important: '#plugin-boilerplate-root',
	content: [
		'./**/*.php',
		'./src/**/*.{js,ts,jsx,tsx}',
	],
	corePlugins: {
		preflight: false,
	},
	theme: {
		extend: {
			colors: {
				wp: {
					bg: '#f0f0f1',
					btn: {
						DEFAULT: '#2271b1',
						hover: '#135e96',
						disabled: '#a7aaad',
					},
					border: '#ddd',
				},
				boilerplate: {
					primary: '#3858e9',
					success: '#4ab866',
					error: '#dc2626',
					warning: '#f59e0b',
				},
			},
			spacing: {
				'wp-sm': '8px',
				'wp-md': '12px',
				'wp-lg': '16px',
				'wp-xl': '24px',
			},
		},
	},
	plugins: [],
};
