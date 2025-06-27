<template>
    <div>
        <div class="music-box">
        <button class="music-box-toggle-btn"></button>

        <!-- Tombol "unmute" akan muncul saat audio sedang menyala -->
        <button class="music" id="unmute-sound" @click="unMuteAudio" v-show="!isMute">
            <span class="uk-icon uk-icon-image"
            style="background-image: url('assets/images/unmute.png'); margin-top: -5px;"></span>
        </button>

        <!-- Tombol "mute" akan muncul saat audio sedang diam -->
        <button class="music" id="mute-sound" @click="muteAudio" v-show="isMute">
            <span class="uk-icon uk-icon-image"
            style="background-image: url('assets/images/mute.png'); margin-top: -5px;"></span>
        </button>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            isMute: false, // Default: mute
        };
    },
    mounted() {
        const audio = document.getElementById('audio');
        if (audio) {
            document.body.addEventListener('click', () => {
            if (this.isMute === false && audio.paused) {
                audio.muted = false;
                audio.play().catch(() => {
                console.warn("Play gagal, user perlu klik lagi.");
                });
            }
            }, { once: true }); // hanya sekali
        }
    },
    methods: {
        unMuteAudio() {
            const audio = document.getElementById('audio');
            if (audio) {
                audio.muted = true; // mute audio
                audio.pause();
                this.isMute = true;
            }
        },
        muteAudio() {
        const audio = document.getElementById('audio');
            if (audio) {
                audio.muted = false;

                // Safari hanya mengizinkan play() dipanggil langsung dari event klik
                const playPromise = audio.play();

                if (playPromise !== undefined) {
                playPromise
                    .then(() => {
                    this.isMute = false;
                    })
                    .catch((err) => {
                        console.warn("Safari iOS menolak audio.play():", err);
                        alert("Safari memblokir audio. Ketuk lagi untuk memulai musik.");
                    });
                }
            }
        }
    },
};
</script>

<style scoped>
.music-box {
    position: fixed;
    width: 37px;
    height: 160px;
    z-index: 9;
    bottom: 81px;
    right: 10px;
}

.music-box button {
    background: #FBFBFB;
    box-shadow: 0 1px 3px 0 rgba(0,0,0,.1), 0 1px 2px 0 rgba(0,0,0,.06);
    width: 37px;
    height: 37px;
    font-size: 18px;
    outline: 0;
    padding: 0;
    margin: 0;
    position: absolute;
    right: 0;
    bottom: 20px;
    border-radius: 50%;
    border: 0;
}

.music {
    background: none !important;
    position: relative;
    top: 103px;
    right: 180px;
}

.music:focus {
    outline: none;
}
</style>