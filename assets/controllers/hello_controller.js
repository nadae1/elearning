import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        console.log('Stimulus fonctionne !');
    }

    // Méthode qui sera appelée par le bouton
    click() {
        alert('Bouton cliqué ! ✅');
    }
}
