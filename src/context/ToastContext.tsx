import React, { createContext, useContext, useState, ReactNode } from 'react';

interface Toast {
	id: string;
	message: string;
	type: 'success' | 'error' | 'info';
	duration?: number;
}

interface ToastContextType {
	toasts: Toast[];
	addToast: ( message: string, type: Toast['type'], duration?: number ) => void;
	removeToast: ( id: string ) => void;
}

const ToastContext = createContext<ToastContextType | undefined>( undefined );

export const ToastProvider: React.FC<{ children: ReactNode }> = ( {
	children,
} ) => {
	const [ toasts, setToasts ] = useState<Toast[]>( [] );

	const addToast = (
		message: string,
		type: Toast['type'],
		duration: number = 3000
	) => {
		const id = Math.random().toString( 36 ).substr( 2, 9 );
		const toast: Toast = { id, message, type, duration };

		setToasts( ( prev ) => [ ...prev, toast ] );

		if ( duration ) {
			setTimeout( () => removeToast( id ), duration );
		}
	};

	const removeToast = ( id: string ) => {
		setToasts( ( prev ) => prev.filter( ( t ) => t.id !== id ) );
	};

	return (
		<ToastContext.Provider value={{ toasts, addToast, removeToast }}>
			{children}
		</ToastContext.Provider>
	);
};

export const useToast = (): ToastContextType => {
	const context = useContext( ToastContext );
	if ( ! context ) {
		throw new Error( 'useToast must be used within ToastProvider' );
	}
	return context;
};
