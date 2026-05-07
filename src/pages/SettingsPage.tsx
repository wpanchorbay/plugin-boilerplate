import React, { useState, useEffect } from 'react';
import { apiClient } from '@/utils/api';
import { useToast } from '@/context/ToastContext';
import { useSettingsStore } from '@/store/settingsStore';

const SettingsPage: React.FC = () => {
	const { addToast } = useToast();
	const { settings: globalSettings, setSettings } = useSettingsStore();
	const [ settings, setLocalSettings ] = useState( globalSettings );
	const [ saving, setSaving ] = useState( false );

	useEffect( () => {
		const loadSettings = async () => {
			try {
				const data = await apiClient.get( '/settings' );
				setSettings( data );
				setLocalSettings( data );
			} catch ( err ) {
				const message =
					err instanceof Error
						? err.message
						: 'Failed to load settings';
				addToast( message, 'error' );
			}
		};

		loadSettings();
	}, [] );

	const handleChange = ( key: string, value: any ) => {
		setLocalSettings( ( prev: any ) => ( { ...prev, [key]: value } ) );
	};

	const handleSave = async () => {
		setSaving( true );
		try {
			const updated = await apiClient.put( '/settings', settings );
			setSettings( updated );
			addToast( 'Settings saved successfully', 'success' );
		} catch ( err ) {
			const message =
				err instanceof Error ? err.message : 'Failed to save settings';
			addToast( message, 'error' );
		} finally {
			setSaving( false );
		}
	};

	if ( ! settings ) {
		return <div>Loading settings...</div>;
	}

	return (
		<div className="plugin-boilerplate-page">
			<h2>Settings</h2>
			<div className="plugin-boilerplate-settings-form">
				<div className="plugin-boilerplate-form-group">
					<label>
						<input
							type="checkbox"
							checked={settings.enabled || false}
							onChange={( e ) =>
								handleChange( 'enabled', e.target.checked )
							}
						/>
						Enable Plugin
					</label>
				</div>

				<div className="plugin-boilerplate-form-group">
					<label>Primary Color</label>
					<input
						type="color"
						value={settings.primary_color || '#3858e9'}
						onChange={( e ) =>
							handleChange( 'primary_color', e.target.value )
						}
					/>
				</div>

				<div className="plugin-boilerplate-form-group">
					<label>Items Per Page</label>
					<input
						type="number"
						value={settings.items_per_page || 10}
						onChange={( e ) =>
							handleChange(
								'items_per_page',
								parseInt( e.target.value )
							)
						}
					/>
				</div>

				<button
					className="plugin-boilerplate-button button-primary"
					onClick={handleSave}
					disabled={saving}
				>
					{saving ? 'Saving...' : 'Save Settings'}
				</button>
			</div>
		</div>
	);
};

export default SettingsPage;
