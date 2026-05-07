import React from 'react';
import ReactDOM from 'react-dom/client';
import { HashRouter } from 'react-router-dom';
import App from './App';
import { ToastProvider } from './context/ToastContext';

// Initialize React root.
const container = document.getElementById( 'plugin-boilerplate-root' );

if ( container ) {
	const root = ReactDOM.createRoot( container );

	root.render(
		<React.StrictMode>
			<HashRouter>
				<ToastProvider>
					<App />
				</ToastProvider>
			</HashRouter>
		</React.StrictMode>
	);

	// Expose hooks to window for Pro plugin access.
	if ( window ) {
		window.boilerplate = {
			React,
			ReactDOM,
		};
	}
}
