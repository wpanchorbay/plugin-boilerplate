import React, { useState } from 'react';
import { Example } from '@/store/exampleStore';

interface ExampleFormProps {
	initialData?: Example;
	onSubmit: ( data: any ) => Promise<void>;
	onCancel: () => void;
}

const ExampleForm: React.FC<ExampleFormProps> = ( {
	initialData,
	onSubmit,
	onCancel,
} ) => {
	const [ data, setData ] = useState( {
		title: initialData?.title || '',
		description: initialData?.description || '',
		color: initialData?.color || '#3858e9',
		status: initialData?.status || 'active',
	} );
	const [ loading, setLoading ] = useState( false );

	const handleChange = ( key: string, value: any ) => {
		setData( ( prev ) => ( { ...prev, [key]: value } ) );
	};

	const handleSubmit = async ( e: React.FormEvent ) => {
		e.preventDefault();
		setLoading( true );
		try {
			await onSubmit( data );
		} finally {
			setLoading( false );
		}
	};

	return (
		<form onSubmit={handleSubmit} className="plugin-boilerplate-form">
			<div className="plugin-boilerplate-form-group">
				<label htmlFor="title">Title</label>
				<input
					id="title"
					type="text"
					value={data.title}
					onChange={( e ) => handleChange( 'title', e.target.value )}
					required
					className="plugin-boilerplate-input"
				/>
			</div>

			<div className="plugin-boilerplate-form-group">
				<label htmlFor="description">Description</label>
				<textarea
					id="description"
					value={data.description}
					onChange={( e ) =>
						handleChange( 'description', e.target.value )
					}
					className="plugin-boilerplate-textarea"
				/>
			</div>

			<div className="plugin-boilerplate-form-row">
				<div className="plugin-boilerplate-form-group">
					<label htmlFor="color">Color</label>
					<input
						id="color"
						type="color"
						value={data.color}
						onChange={( e ) => handleChange( 'color', e.target.value )}
						className="plugin-boilerplate-color"
					/>
				</div>

				<div className="plugin-boilerplate-form-group">
					<label htmlFor="status">Status</label>
					<select
						id="status"
						value={data.status}
						onChange={( e ) => handleChange( 'status', e.target.value )}
						className="plugin-boilerplate-select"
					>
						<option value="active">Active</option>
						<option value="inactive">Inactive</option>
						<option value="draft">Draft</option>
					</select>
				</div>
			</div>

			<div className="plugin-boilerplate-form-actions">
				<button
					type="submit"
					className="plugin-boilerplate-button button-primary"
					disabled={loading}
				>
					{loading ? 'Saving...' : 'Save'}
				</button>
				<button
					type="button"
					className="plugin-boilerplate-button"
					onClick={onCancel}
				>
					Cancel
				</button>
			</div>
		</form>
	);
};

export default ExampleForm;
