import { create } from 'zustand';

export interface Example {
	id: number;
	title: string;
	description: string;
	color: string;
	status: 'active' | 'inactive' | 'draft';
	created: string;
	modified: string;
}

interface ExampleStore {
	examples: Example[];
	loading: boolean;
	error: string | null;
	setExamples: ( examples: Example[] ) => void;
	addExample: ( example: Example ) => void;
	updateExample: ( id: number, example: Partial<Example> ) => void;
	deleteExample: ( id: number ) => void;
	setLoading: ( loading: boolean ) => void;
	setError: ( error: string | null ) => void;
}

export const useExampleStore = create<ExampleStore>( ( set ) => ( {
	examples: [],
	loading: false,
	error: null,

	setExamples: ( examples ) => set( { examples } ),
	addExample: ( example ) =>
		set( ( state ) => ( { examples: [ example, ...state.examples ] } ) ),
	updateExample: ( id, updates ) =>
		set( ( state ) => ( {
			examples: state.examples.map( ( e ) =>
				e.id === id ? { ...e, ...updates } : e
			),
		} ) ),
	deleteExample: ( id ) =>
		set( ( state ) => ( {
			examples: state.examples.filter( ( e ) => e.id !== id ),
		} ) ),
	setLoading: ( loading ) => set( { loading } ),
	setError: ( error ) => set( { error } ),
} ) );
