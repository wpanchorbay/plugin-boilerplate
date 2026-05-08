import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { apiClient } from '@/utils/api';
import { useToast } from '@/context/ToastContext';
import { useExample } from '@/hooks/useExamples';
import ExampleForm from '@/components/Example/ExampleForm';

const EditExamplePage: React.FC = () => {
	const { id } = useParams();
	const navigate = useNavigate();
	const { addToast } = useToast();
	const { example, loading, error } = useExample( id || '' );

	const handleSubmit = async ( data: any ) => {
		try {
			if ( id ) {
				await apiClient.put( `/examples/${ id }`, data );
				addToast( 'Example updated successfully', 'success' );
			} else {
				await apiClient.post( '/examples', data );
				addToast( 'Example created successfully', 'success' );
			}
			navigate( '/examples' );
		} catch ( err ) {
			const message =
				err instanceof Error ? err.message : 'Failed to save example';
			addToast( message, 'error' );
		}
	};

	if ( loading ) {
		return (
			<div className="plugin-boilerplate-page">
				<div className="plugin-boilerplate-card">Loading...</div>
			</div>
		);
	}

	if ( error ) {
		return <div className="plugin-boilerplate-error">{error}</div>;
	}

	return (
		<div className="plugin-boilerplate-page">
			<div className="plugin-boilerplate-page-header">
				<h2 className="plugin-boilerplate-page-title">
					{id ? 'Edit Example' : 'New Example'}
				</h2>
			</div>
			<ExampleForm
				initialData={example}
				onSubmit={handleSubmit}
				onCancel={() => navigate( '/examples' )}
			/>
		</div>
	);
};

export default EditExamplePage;
