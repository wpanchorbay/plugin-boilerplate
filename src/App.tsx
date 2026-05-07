import React from 'react';
import { Routes, Route } from 'react-router-dom';
import AdminLayout from './layouts/AdminLayout';
import ExamplesPage from './pages/ExamplesPage';
import EditExamplePage from './pages/EditExamplePage';
import SettingsPage from './pages/SettingsPage';
import DashboardPage from './pages/DashboardPage';

const App: React.FC = () => {
	return (
		<AdminLayout>
			<Routes>
				<Route path="/" element={<DashboardPage />} />
				<Route path="/examples" element={<ExamplesPage />} />
				<Route path="/examples/:id" element={<EditExamplePage />} />
				<Route path="/new" element={<EditExamplePage />} />
				<Route path="/settings" element={<SettingsPage />} />
			</Routes>
		</AdminLayout>
	);
};

export default App;
