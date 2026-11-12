import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { viteStaticCopy } from 'vite-plugin-static-copy';
import  path from 'path';

export default defineConfig({
	//base: '/',
	//root: path.resolve(__dirname, 'resources'),
	resolve: {
		alias: {
			'@vendor': path.resolve(__dirname, 'vendor'),
			'@resources': path.resolve(__dirname, 'resources'),
			'@node': path.resolve(__dirname, 'node_modules'),
			'jquery': 'jquery',
			'~bootstrap': path.resolve(__dirname, '/node_modules/bootstrap'),
			'~fontawesome': path.resolve(__dirname,'/node_modules/@fortawesome/fontawesome-free')
		},
	},
	plugins: [
		laravel({
			input: [
				'resources/scss/app.scss',
				'resources/js/app.js'
			],
			refresh: true,
		}),
		viteStaticCopy({
			targets: [
				{
					src :  'node_modules/@fortawesome/fontawesome-free/webfonts/',
					dest : 'fonts/',
					rename: { stripBase: 4 }
				}
			]
		})
	],
	server: {
		// Required for Sail/Docker
		host: '0.0.0.0',
		hmr: {
			host: 'localhost',
		},
		// CRITICAL: Allow Vite to serve files from vendor directory
		fs: {
			allow: [
				path.resolve(__dirname, 'vendor'),
				path.resolve(__dirname, 'resources'),
			],
		},
	},
	css: {
		preprocessorOptions: {
			scss: {
				// Allow SCSS to resolve imports from vendor directory
				includePaths: [
					path.resolve(__dirname, 'vendor'),
					path.resolve(__dirname, 'node_modules'),
				],
			},
		},
	}
});