import './bootstrap';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

import JsonViewer from "@andypf/json-viewer"

// Import Chart.js
import { Chart } from 'chart.js';

// Import flatpickr
import flatpickr from 'flatpickr';
import { Spanish } from "flatpickr/dist/l10n/es.js"
window.flatpickr = flatpickr
window.Spanish = Spanish

import autonumeric from 'autonumeric';
window.AutoNumeric = autonumeric;

import moment from 'moment';
window.moment = moment;


// import Quill from 'quill';
// window.Quill = Quill;

// Import TailwindCSS variables
import { tailwindConfig } from './utils';

window.Alpine = Alpine;

Alpine.plugin(focus);

import './euromatica/components';
Alpine.start();
