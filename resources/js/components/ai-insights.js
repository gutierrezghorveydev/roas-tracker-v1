export default (initialEndpoint) => ({
    loading: false,
    insight: '',
    driver: '',
    error: false,
    completed: false,
    endpoint: initialEndpoint,

    scrollToBottom() {
        this.$nextTick(() => {
            if (this.$refs.scrollContainer) {
                this.$refs.scrollContainer.scrollTop = this.$refs.scrollContainer.scrollHeight;
            }
        });
    },

    focusComponent() {
        // Applying a slight delay to ensure the browser waits for the 500px expansion CSS transition
        setTimeout(() => {
            if (this.$refs.mainContainer) {
                this.$refs.mainContainer.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
        }, 100);
    },

    async generate(stats) {
        if (this.loading) return;
        
        this.loading = true;
        this.error = false;
        this.insight = ''; 
        this.completed = false;

        // Triggering the UI focus to center the component for a cinematic experience
        this.focusComponent();

        try {
            const payload = {
                stats: {
                    revenue: stats.revenue ?? 0,
                    spend: stats.spend ?? 0,
                    roas: stats.roas ?? 0 // Ensure this matches the key name in your stats object
                }
            };
            const response = await fetch(this.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                // I am now sending the structured payload constant instead of the raw stats object
                body: JSON.stringify(payload) 
            });

            const data = await response.json();
            
            // Checking if the server returned a validation or service error
            if (!response.ok) throw new Error(data.message || 'Server Error');
            
            this.driver = data.driver;
            this.typeWriter(data.insight);
        } catch (err) {
            this.error = true;
            this.insight = `⚠️ Error: ${err.message}`;
            this.loading = false;
        }
    },

    typeWriter(text) {
        let i = 0;
        const speed = 12;
        this.insight = '';
        
        const timer = setInterval(() => {
            if (i < text.length) {
                this.insight += text.charAt(i);
                
                // Switching off the main loading state once the first character appears
                if (i === 0) this.loading = false;
                
                this.scrollToBottom();
                i++;
            } else {
                this.completed = true;
                window.dispatchEvent(new CustomEvent('insight-generated'));
                clearInterval(timer);
                
                // Final scroll adjustment to ensure the full response is visible
                setTimeout(() => this.scrollToBottom(), 100);
            }
        }, speed);
    }
});