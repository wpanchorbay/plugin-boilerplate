/**
 * Formatting Utilities
 */

export const formatDate = ( dateString: string ): string => {
	return new Date( dateString ).toLocaleDateString( 'en-US', {
		year: 'numeric',
		month: 'short',
		day: 'numeric',
	} );
};

export const formatDateTime = ( dateString: string ): string => {
	return new Date( dateString ).toLocaleString( 'en-US', {
		year: 'numeric',
		month: 'short',
		day: 'numeric',
		hour: '2-digit',
		minute: '2-digit',
	} );
};

export const truncate = ( text: string, length: number ): string => {
	return text.length > length ? `${ text.slice( 0, length ) }...` : text;
};

export const capitalize = ( text: string ): string => {
	return text.charAt( 0 ).toUpperCase() + text.slice( 1 );
};
