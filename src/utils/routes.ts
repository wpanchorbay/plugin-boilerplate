/**
 * Route Definitions
 */

export const routes = [
	{
		path: '/',
		label: 'Dashboard',
		icon: 'dashboard',
	},
	{
		path: '/examples',
		label: 'Examples',
		icon: 'list',
	},
	{
		path: '/settings',
		label: 'Settings',
		icon: 'settings',
	},
];

export const getRouteLabel = ( path: string ): string => {
	const route = routes.find( ( r ) => r.path === path );
	return route?.label || 'Unknown';
};
