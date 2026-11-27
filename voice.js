// Voice Recognition for Train Search (Speech-to-Text)

// Check browser support
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

if (!SpeechRecognition) {
    console.warn('Speech Recognition API not supported in this browser');
}

const voiceSearchBtn = document.getElementById('voice-search-btn');
const voiceStatus = document.getElementById('voice-status');
let isListening = false;
let recognition = null; // persistent recognition instance

// Initialize voice recognition (singleton)
function initializeVoiceSearch() {
    if (!SpeechRecognition) {
        showAlert('Voice search not supported in your browser', 'warning');
        return null;
    }

    if (recognition) return recognition;

    recognition = new SpeechRecognition();

    // Settings
    recognition.continuous = false;
    recognition.interimResults = true;
    recognition.lang = 'en-US';

    // Start listening
    recognition.onstart = function() {
        isListening = true;
        if (voiceStatus) {
            voiceStatus.textContent = '🎤 Listening...';
            voiceStatus.style.color = '#e74c3c';
        }
        if (voiceSearchBtn) {
            voiceSearchBtn.style.backgroundColor = '#e74c3c';
        }
    };

    // Process interim results
    recognition.onresult = function(event) {
        let transcript = '';

        for (let i = event.resultIndex; i < event.results.length; i++) {
            const transcriptSegment = event.results[i][0].transcript;
            transcript += transcriptSegment;
        }

        // Update status with interim transcript
        if (voiceStatus) {
            voiceStatus.textContent = '🎤 Listening... ' + transcript;
            voiceStatus.style.color = '#e74c3c';
        }

        // Update input field with voice input if present
        const searchInput = document.getElementById('voice-input');
        if (searchInput) {
            searchInput.value = transcript;
        }

        if (event.results[event.results.length - 1].isFinal) {
            processVoiceCommand(transcript);
        }
    };

    // Handle errors
    recognition.onerror = function(event) {
        console.error('Speech recognition error', event.error);
        if (voiceStatus) {
            if (event.error === 'not-allowed' || event.error === 'permission-denied') {
                voiceStatus.textContent = '❌ Microphone access denied';
            } else {
                voiceStatus.textContent = '❌ Error: ' + event.error;
            }
            voiceStatus.style.color = '#e74c3c';
        }
        // reset listening flag
        isListening = false;
    };

    // End of listening
    recognition.onend = function() {
        isListening = false;
        if (voiceStatus) {
            voiceStatus.textContent = '✓ Voice search ready';
            voiceStatus.style.color = '#27ae60';
        }
        if (voiceSearchBtn) {
            voiceSearchBtn.style.backgroundColor = '';
        }
    };

    return recognition;
}

// Process voice commands
function processVoiceCommand(transcript) {
    const lowerTranscript = transcript.toLowerCase();

    // Extract cities and dates from voice input
    const cityPattern = /from (.+?) to (.+?)(?:\s|$)/i;
    const datePattern = /(\d{1,2}[/-]\d{1,2}[/-]\d{2,4})/;

    const cityMatch = lowerTranscript.match(cityPattern);
    const dateMatch = lowerTranscript.match(datePattern);

    if (cityMatch) {
        const fromCity = cityMatch[1].trim();
        const toCity = cityMatch[2].trim();

        const fromCityInput = document.getElementById('from_city');
        const toCityInput = document.getElementById('to_city');

        if (fromCityInput) fromCityInput.value = fromCity;
        if (toCityInput) toCityInput.value = toCity;
    }

    if (dateMatch) {
        const dateInput = document.getElementById('travel_date');
        if (dateInput) dateInput.value = dateMatch[1];
    }

    showAlert('Voice command processed successfully', 'success');
}

// Toggle voice search
function toggleVoiceSearch() {
    if (!SpeechRecognition) {
        showAlert('Voice search not supported', 'warning');
        return;
    }

    const rec = initializeVoiceSearch();
    if (!rec) return;

    if (isListening) {
        try {
            rec.stop();
        } catch (e) {
            console.warn('Error stopping recognition:', e);
        }
    } else {
        try {
            rec.start();
        } catch (e) {
            console.warn('Error starting recognition:', e);
        }
    }
}

// Attach event listener when page loads
document.addEventListener('DOMContentLoaded', function() {
    const voiceBtn = document.getElementById('voice-search-btn');
    if (voiceBtn) {
        voiceBtn.addEventListener('click', toggleVoiceSearch);
    }
});

// Export functions
window.toggleVoiceSearch = toggleVoiceSearch;
window.processVoiceCommand = processVoiceCommand;
