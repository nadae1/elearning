// assets/stimulus_bootstrap.js
import { Application } from '@hotwired/stimulus';
import 'bootstrap';

// démarre Stimulus
const application = Application.start();

// automatiquement enregistre tous les contrôleurs du dossier controllers
const context = require.context('./controllers', true, /\.js$/);
context.keys().forEach((key) => {
    const controller = context(key).default;
    const name = key.replace(/^\.\/(.*)\.js$/, '$1');
    application.register(name, controller);
});

export { application };
