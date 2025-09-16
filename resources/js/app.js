/**
 * First we will load all of this project's JavaScript dependencies which
 * includes React and other helpers. It's a great starting point while
 * building robust, powerful web applications using React + Laravel.
 */

require('./bootstrap');

/**
 * Next, we will create a fresh React component instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

// Import React and ReactDOM
import React from 'react';
import ReactDOM from 'react-dom';

// Import the SubmitForm component for profiles
import SubmitForm from './components/submitform';

// Mount the component if we're on the submit form page
if (document.getElementById('app')) {
    const element = document.getElementById('app');
    ReactDOM.render(
        <React.StrictMode>
            <SubmitForm />
        </React.StrictMode>,
        element
    );
}