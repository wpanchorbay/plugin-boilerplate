import React from 'react';
import { Link, useLocation } from 'react-router-dom';
import { routes } from '@/utils/routes';
import '../styles/layout.css';

interface AdminLayoutProps {
	children: React.ReactNode;
}

const AdminLayout: React.FC<AdminLayoutProps> = ( { children } ) => {
	const location = useLocation();
	const currentPath = location.pathname;

	return (
		<div className="plugin-boilerplate-layout">
			<aside className="plugin-boilerplate-sidebar">
				<div className="plugin-boilerplate-sidebar-header">
					<h1>Boilerplate</h1>
				</div>
				<nav className="plugin-boilerplate-nav">
					{routes.map( ( route ) => (
						<Link
							key={route.path}
							to={route.path}
							className={`plugin-boilerplate-nav-link ${ 
								currentPath === route.path ? 'active' : '' 
							}`}
						>
							{route.label}
						</Link>
					) )}
				</nav>
			</aside>

			<main className="plugin-boilerplate-main">
				<div className="plugin-boilerplate-container">
					{children}
				</div>
			</main>
		</div>
	);
};

export default AdminLayout;
