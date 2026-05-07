import { create } from 'zustand';

export interface Settings {
	enabled: boolean;
	primary_color: string;
	show_table: boolean;
	items_per_page: number;
	auto_sync: boolean;
	[key: string]: any;
}

interface SettingsStore {
	settings: Settings | null;
	loading: boolean;
	error: string | null;
	setSettings: ( settings: Settings ) => void;
	setLoading: ( loading: boolean ) => void;
	setError: ( error: string | null ) => void;
}

export const useSettingsStore = create<SettingsStore>( ( set ) => ( {
	settings: null,
	loading: false,
	error: null,

	setSettings: ( settings ) => set( { settings } ),
	setLoading: ( loading ) => set( { loading } ),
	setError: ( error ) => set( { error } ),
} ) );
