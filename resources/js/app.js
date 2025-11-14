import './bootstrap';
import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';
import Chart from 'chart.js/auto';

// Make Alpine and charts available globally
window.Alpine = Alpine;
window.ApexCharts = ApexCharts;
window.Chart = Chart;

// Alpine components
Alpine.data('diffViewer', () => ({
    original: '',
    modified: '',
    diff: [],

    generateDiff() {
        const originalLines = this.original.split('\n');
        const modifiedLines = this.modified.split('\n');
        this.diff = [];

        const maxLength = Math.max(originalLines.length, modifiedLines.length);

        for (let i = 0; i < maxLength; i++) {
            const origLine = originalLines[i] || '';
            const modLine = modifiedLines[i] || '';

            if (origLine === modLine) {
                this.diff.push({ type: 'unchanged', content: origLine });
            } else if (origLine && !modLine) {
                this.diff.push({ type: 'removed', content: origLine });
            } else if (!origLine && modLine) {
                this.diff.push({ type: 'added', content: modLine });
            } else {
                this.diff.push({ type: 'removed', content: origLine });
                this.diff.push({ type: 'added', content: modLine });
            }
        }
    }
}));

Alpine.data('promptPlayground', () => ({
    prompt: '',
    model: 'gpt-4o',
    temperature: 0.7,
    maxTokens: 1000,
    response: '',
    loading: false,

    async executePrompt() {
        this.loading = true;
        this.response = '';

        try {
            const response = await fetch('/api/prompts/execute', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    prompt: this.prompt,
                    model: this.model,
                    temperature: this.temperature,
                    max_tokens: this.maxTokens
                })
            });

            const data = await response.json();
            this.response = data.response;
        } catch (error) {
            this.response = 'Error: ' + error.message;
        } finally {
            this.loading = false;
        }
    }
}));

Alpine.data('folderTree', () => ({
    expanded: {},

    toggle(id) {
        this.expanded[id] = !this.expanded[id];
    },

    isExpanded(id) {
        return this.expanded[id] || false;
    }
}));

Alpine.start();
