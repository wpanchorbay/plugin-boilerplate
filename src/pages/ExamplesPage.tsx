import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { apiClient } from '@/utils/api';
import { useToast } from '@/context/ToastContext';
import { useExampleStore } from '@/store/exampleStore';
import ExampleTable from '@/components/Example/ExampleTable';
import ExampleForm from '@/components/Example/ExampleForm';

const ExamplesPage: React.FC = () => {
	const navigate = useNavigate();
	const { addToast } = useToast();
	const { examples, setExamples, setLoading } = useExampleStore();
	const [ showForm, setShowForm ] = useState( false );

	// Fetch examples on mount.
	useEffect( () => {
		const loadExamples = async () => {
			setLoading( true );
			try {
				const data = await apiClient.get( '/examples' );
				setExamples( data );
			} catch ( err ) {
				const message =
					err instanceof Error ? err.message : 'Failed to load examples';
				addToast( message, 'error' );
			} finally {
				setLoading( false );
			}
		};

		loadExamples();
	}, [] );

	const handleCreateExample = async ( data: any ) => {
		try {
			const newExample = await apiClient.post( '/examples', data );
			setExamples( [ newExample, ...examples ] );
			addToast( 'Example created successfully', 'success' );
			setShowForm( false );
		} catch ( err ) {
			const message =
				err instanceof Error ? err.message : 'Failed to create example';
			addToast( message, 'error' );
		}
	};

	const handleDeleteExample = async ( id: number ) => {
		if ( ! confirm( 'Are you sure?' ) ) {
			return;
		}

		try {
			await apiClient.delete( `/examples/${ id }` );
			setExamples( examples.filter( ( e ) => e.id !== id ) );
			addToast( 'Example deleted successfully', 'success' );
		} catch ( err ) {
			const message =
				err instanceof Error ? err.message : 'Failed to delete example';
			addToast( message, 'error' );
		}
	};

	return (
		<div className="plugin-boilerplate-page">
			<div className="plugin-boilerplate-page-header">
				<h2 className="plugin-boilerplate-page-title">Examples</h2>
				<button
					className="plugin-boilerplate-button button-primary"
					onClick={() => setShowForm( ! showForm )}
				>
					{showForm ? 'Cancel' : 'New Example'}
				</button>
			</div>

			{showForm && (
				<ExampleForm
					onSubmit={handleCreateExample}
					onCancel={() => setShowForm( false )}
				/>
			)}

			<ExampleTable
				examples={examples}
				onEdit={( id ) => navigate( `/examples/${ id }` )}
				onDelete={handleDeleteExample}
			/>
		</div>
	);
};

export default ExamplesPage;
