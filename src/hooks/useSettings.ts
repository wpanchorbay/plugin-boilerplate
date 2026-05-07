import { useEffect } from 'react';
import { useSettingsStore } from '@/store/settingsStore';
import { useAsync } from './useAsync';
import { apiClient } from '@/utils/api';

export const useSettings = () => {
	const { settings, setSettings, setLoading, setError } = useSettingsStore();

	const { execute: fetchSettings } = useAsync( () =>
		apiClient.get( '/settings' )
	);

	useEffect( () => {
		const loadSettings = async () => {
			setLoading( true );
			try {
				const data = await fetchSettings();
				setSettings( data );
			} catch ( err ) {
				setError(
					err instanceof Error ? err.message : 'Failed to load settings'
				);
			} finally {
				setLoading( false );
			}
		};

		loadSettings();
	}, [] );

	return { settings };
};
