/*
 * Welcome to your app's main JavaScript file!
 *
 * We recommend including the built version of this JavaScript file
 * (and its CSS file) in your base layout (base.html.twig).
 */

import './assets/scss/app.scss';
import React from 'react';
import { createRoot } from 'react-dom/client';
import { ApolloProvider } from '@apollo/client';
import { client } from './services/client.js';
import AppRouter from './routes/AppRouter.jsx';

// Import needed components.
const root = createRoot(document.getElementById('entry'));
root.render(
  <ApolloProvider client={client}>
    <AppRouter />
  </ApolloProvider>
);
