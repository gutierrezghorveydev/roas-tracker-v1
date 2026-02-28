export default (route) => ({
    analysis: '',
    loading: false,
    error: false,

    async getAiInsights(stats) {
        this.loading = true;
        this.error = false;
        
        try {
            const response = await fetch(route, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(stats)
            });
            // ... resto de la lógica
        } catch (err) {
            this.error = true;
            this.analysis = err.message;
        } finally {
            this.loading = false;
        }
    }
})