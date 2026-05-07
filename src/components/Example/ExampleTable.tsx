import React from 'react';
import { Example } from '@/store/exampleStore';
import { formatDate } from '@/utils/formatting';

interface ExampleTableProps {
	examples: Example[];
	onEdit: ( id: number ) => void;
	onDelete: ( id: number ) => void;
}

const ExampleTable: React.FC<ExampleTableProps> = ( {
	examples,
	onEdit,
	onDelete,
} ) => {
	if ( examples.length === 0 ) {
		return (
			<div className="plugin-boilerplate-empty">
				No examples found. Create one to get started!
			</div>
		);
	}

	return (
		<table className="plugin-boilerplate-table">
			<thead>
				<tr>
					<th>Title</th>
					<th>Status</th>
					<th>Created</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				{examples.map( ( example ) => (
					<tr key={example.id}>
						<td className="plugin-boilerplate-title">
							<strong>{example.title}</strong>
							<small>{example.description?.slice( 0, 50 )}</small>
						</td>
						<td>
							<span
								className={`plugin-boilerplate-badge plugin-boilerplate-badge-${ 
									example.status 
								}`}
								style={{ backgroundColor: example.color }}
							>
								{example.status}
							</span>
						</td>
						<td>{formatDate( example.created )}</td>
						<td className="plugin-boilerplate-actions">
							<button
								className="plugin-boilerplate-button button-small"
								onClick={() => onEdit( example.id )}
							>
								Edit
							</button>
							<button
								className="plugin-boilerplate-button button-small button-danger"
								onClick={() => onDelete( example.id )}
							>
								Delete
							</button>
						</td>
					</tr>
				) )}
			</tbody>
		</table>
	);
};

export default ExampleTable;
