import { apiClient } from '@/utils/api';
import { useToast } from '@/context/ToastContext';
import React, { useState, useEffect } from 'react';
import { useSettingsStore } from '@/store/settingsStore';

const SettingsPage: React.FC = () => {
	const { addToast } = useToast();
	const { settings: globalSettings, setSettings } = useSettingsStore();
	const [ settings, setLocalSettings ] = useState( globalSettings );
	const [ saving, setSaving ] = useState( false );
	const [ loading, setLoading ] = useState( ! globalSettings );
	const [ loadError, setLoadError ] = useState<string | null>( null );

	useEffect( () => {
		const loadSettings = async () => {
			setLoading( true );
			setLoadError( null );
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
				setLoadError( message );
			} finally {
				setLoading( false );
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

	if ( loading ) {
		return (
			<div className="plugin-boilerplate-page">
				<div className="plugin-boilerplate-card">Loading settings...</div>
			</div>
		);
	}

	if ( loadError && ! settings ) {
		return (
			<div className="plugin-boilerplate-page">
				<div className="plugin-boilerplate-error">
					{loadError}
				</div>
				<button
					className="plugin-boilerplate-button"
					onClick={() => {
						setLoading( true );
						setLoadError( null );
						apiClient
							.get( '/settings' )
							.then( ( data ) => {
								setSettings( data );
								setLocalSettings( data );
							} )
							.catch( ( err ) => {
								const message =
									err instanceof Error
										? err.message
										: 'Failed to load settings';
								addToast( message, 'error' );
								setLoadError( message );
							} )
							.finally( () => setLoading( false ) );
					}}
				>
					Retry
				</button>
			</div>
		);
	}

	if ( ! settings ) {
		return <div className="plugin-boilerplate-error">Settings not available.</div>;
	}

	return (
		<div className="plugin-boilerplate-page">
			<div className="plugin-boilerplate-page-header">
				<h2 className="plugin-boilerplate-page-title">Settings</h2>
			</div>
			<div className="plugin-boilerplate-settings-form">
				<div>
					<label htmlFor="enabled" className="plugin-boilerplate-checkbox-label">
						<span>Enabled</span>
						<input
							id="enabled"
							type="checkbox"
							className="plugin-boilerplate-checkbox"
							checked={settings.enabled || false}
							onChange={( e ) => handleChange( 'enabled', e.target.checked )}
						/>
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
						className="plugin-boilerplate-color"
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
						className="plugin-boilerplate-input"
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
