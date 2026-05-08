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

	private getNonce(): string {
		return ( window as any ).pluginBoilerplate?.nonce || '';
	}

	private async parseErrorMessage( response: Response ): Promise<string> {
		// Try to read WP REST error shapes: { message }, or { data: { message } }, etc.
		try {
			const body = await response.json();
			if ( body?.message && typeof body.message === 'string' ) {
				return body.message;
			}
			if ( body?.data?.message && typeof body.data.message === 'string' ) {
				return body.data.message;
			}
			if ( body?.data?.status ) {
				return `API error: ${ body.data.status }`;
			}
		} catch {
			// ignore
		}

		return `API error: ${ response.status } ${ response.statusText }`;
	}

	private async parseApiResponse<T>( response: Response ): Promise<T> {
		if ( ! response.ok ) {
			throw new Error( await this.parseErrorMessage( response ) );
		}

		const data: ApiResponse<T> = await response.json();
		if ( ! data.success ) {
			throw new Error( data.message || 'API request failed' );
		}
		return data.data as T;
	}

	async get<T>( endpoint: string ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'GET',
			headers: {
				'X-WP-Nonce': this.getNonce(),
			},
		} );
		return this.parseApiResponse<T>( response );
	}

	async post<T>( endpoint: string, payload: any ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': this.getNonce(),
			},
			body: JSON.stringify( payload ),
		} );
		return this.parseApiResponse<T>( response );
	}

	async put<T>( endpoint: string, payload: any ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'PUT',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': this.getNonce(),
			},
			body: JSON.stringify( payload ),
		} );
		return this.parseApiResponse<T>( response );
	}

	async delete<T>( endpoint: string ): Promise<T> {
		const response = await fetch( `${ this.base }${ endpoint }`, {
			method: 'DELETE',
			headers: {
				'X-WP-Nonce': this.getNonce(),
			},
		} );
		return this.parseApiResponse<T>( response );
	}
}

export const apiClient = new ApiClient( apiBase );
