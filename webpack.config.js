const Encore = require('@symfony/webpack-encore');

// Manually configure the runtime environment if not already configured yet by the "encore" command.
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    // directory where compiled assets will be stored
    .setOutputPath('public/build/')
    // public path used by the web server to access the output path
    .setPublicPath('/build')

    /*
     * ENTRY CONFIG
     */
    .addEntry('app', './assets/app.js')

    // Stimulus bridge (required by Symfony since stimulus-bundle is installed)
    .enableStimulusBridge('./assets/controllers.json')

    // Split chunks for better performance
    .splitEntryChunks()

    // One runtime chunk (recommended)
    .enableSingleRuntimeChunk()

    /*
     * FEATURES
     */
    .cleanupOutputBeforeBuild()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())

    // Babel config
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = '3.38';
    })

    // Enable SASS loader (IMPORTANT)
    .enableSassLoader()

;

module.exports = Encore.getWebpackConfig();
