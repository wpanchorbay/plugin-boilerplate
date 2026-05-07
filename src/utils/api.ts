/**
 * API Client
 *
 * Wrapper for REST API calls with error handling.
 */

const apiBase = ( window as any ).pluginBoilerplate?.apiBase || '/wp-json/plugin-boilerplate/v1';

interface ApiResponse<T> {
	success: boolean;
	data?: T;
	message?: string;
}

class ApiClient {
	private base: string;

	constructor( baseUrl: string ) {
		this.base = baseUrl;
	}

	async get<T>( endpoint: string ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }` );
		if ( ! response.ok ) {
			throw new Error( `API error: ${ response.statusText }` );
		}
		const data: ApiResponse<T> = await response.json();
		if ( ! data.success ) {
			throw new Error( data.message || 'API request failed' );
		}
		return data.data as T;
	}

	async post<T>( endpoint: string, payload: any ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': ( window as any ).pluginBoilerplate?.nonce || '',
			},
			body: JSON.stringify( payload ),
		} );
		if ( ! response.ok ) {
			throw new Error( `API error: ${ response.statusText }` );
		}
		const data: ApiResponse<T> = await response.json();
		if ( ! data.success ) {
			throw new Error( data.message || 'API request failed' );
		}
		return data.data as T;
	}

	async put<T>( endpoint: string, payload: any ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'PUT',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': ( window as any ).pluginBoilerplate?.nonce || '',
			},
			body: JSON.stringify( payload ),
		} );
		if ( ! response.ok ) {
			throw new Error( `API error: ${ response.statusText }` );
		}
		const data: ApiResponse<T> = await response.json();
		if ( ! data.success ) {
			throw new Error( data.message || 'API request failed' );
		}
		return data.data as T;
	}

	async delete<T>( endpoint: string ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'DELETE',
			headers: {
				'X-WP-Nonce': ( window as any ).pluginBoilerplate?.nonce || '',
			},
		} );
		if ( ! response.ok ) {
			throw new Error( `API error: ${ response.statusText }` );
		}
		const data: ApiResponse<T> = await response.json();
		if ( ! data.success ) {
			throw new Error( data.message || 'API request failed' );
		}
		return data.data as T;
	}
}

export const apiClient = new ApiClient( apiBase );
