import React from 'react';
import { useEffect } from 'react';
import { useExampleStore } from '@/store/exampleStore';
import { useAsync } from './useAsync';
import { apiClient } from '@/utils/api';

export const useExamples = () => {
	const { examples, setExamples, setLoading, setError } = useExampleStore();

	const { execute: fetchExamples } = useAsync( () =>
		apiClient.get( '/examples' )
	);

	useEffect( () => {
		const loadExamples = async () => {
			setLoading( true );
			try {
				const data = await fetchExamples();
				setExamples( data );
			} catch ( err ) {
				setError(
					err instanceof Error ? err.message : 'Failed to load examples'
				);
			} finally {
				setLoading( false );
			}
		};

		loadExamples();
	}, [] );

	return { examples };
};

export const useExample = ( id: number | string ) => {
	const [ example, setExample ] = React.useState( null );
	const [ loading, setLoading ] = React.useState( true );
	const [ error, setError ] = React.useState( null );

	React.useEffect( () => {
		const loadExample = async () => {
			try {
				const data = await apiClient.get( `/examples/${ id }` );
				setExample( data );
			} catch ( err ) {
				setError(
					err instanceof Error ? err.message : 'Failed to load example'
				);
			} finally {
				setLoading( false );
			}
		};

		if ( id ) {
			loadExample();
		}
	}, [ id ] );

	return { example, loading, error };
};

