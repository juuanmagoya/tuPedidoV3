import './bootstrap';
import { marked } from 'marked';
import DOMPurify from 'dompurify';

window.marked = marked;
window.DOMPurify = DOMPurify;

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
