import { useCallback, useState } from 'react';

interface UseAsyncState<T> {
	data: T | null;
	loading: boolean;
	error: string | null;
}

export const useAsync = <T,>(
	asyncFunction: () => Promise<T>,
	immediate = true
) => {
	const [ state, setState ] = useState<UseAsyncState<T>>( {
		data: null,
		loading: immediate,
		error: null,
	} );

	const execute = useCallback( async () => {
		setState( { data: null, loading: true, error: null } );
		try {
			const response = await asyncFunction();
			setState( { data: response, loading: false, error: null } );
			return response;
		} catch ( err ) {
			const errorMessage =
				err instanceof Error ? err.message : 'An error occurred';
			setState( { data: null, loading: false, error: errorMessage } );
			throw err;
		}
	}, [ asyncFunction ] );

	if ( immediate ) {
		execute();
	}

	return { ...state, execute };
};
