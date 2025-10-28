function data() {
    function getThemeFromLocalStorage() {
        // if user already changed the theme, use it
        return JSON.parse(true);
        // if (window.localStorage.getItem("dark")) {
        //     return JSON.parse(window.localStorage.getItem("dark"));
        // }

        // // else return their preferences
        // return (
        //     !!window.matchMedia &&
        //     window.matchMedia("(prefers-color-scheme: dark)").matches
        // );
    }

    function setThemeToLocalStorage(value) {
        window.localStorage.setItem("dark", value);
    }

    return {
        dark: getThemeFromLocalStorage(),
        toggleTheme() {
            this.dark = !this.dark;
            setThemeToLocalStorage(this.dark);
        },
        isSideMenuOpen: false,
        toggleSideMenu() {
            this.isSideMenuOpen = !this.isSideMenuOpen;
        },
        closeSideMenu() {
            this.isSideMenuOpen = false;
        },
        isNotificationsMenuOpen: false,
        toggleNotificationsMenu() {
            this.isNotificationsMenuOpen = !this.isNotificationsMenuOpen;
        },
        closeNotificationsMenu() {
            this.isNotificationsMenuOpen = false;
        },
        isProfileMenuOpen: false,
        toggleProfileMenu() {
            this.isProfileMenuOpen = !this.isProfileMenuOpen;
        },
        closeProfileMenu() {
            this.isProfileMenuOpen = false;
        },
        isPagesMenuOpen: false,
        togglePagesMenu() {
            this.isPagesMenuOpen = !this.isPagesMenuOpen;
        },
        // Modal
        isModalOpen: false,
        trapCleanup: null,
        openModal(id = "") {
            this.isModalOpen = true;
            this.trapCleanup = focusTrap(
                document.querySelector(id ?? "#modal")
            );
        },
        closeModal() {
            this.isModalOpen = false;
            this.trapCleanup();
        },
        // Modal Custom
        modalNilaiPeserta: false,
        modalNilaiPesertaNIM: "",
        modalNilaiLoading: true,
        dataNilaiPeserta: null,
        dataPeserta: null,
        openModalNilaiPeserta(nim) {
            if (this.modalNilaiPesertaNIM && this.modalNilaiPeserta && !modalNilaiLoading){
                return;
            } else {
                this.modalNilaiPeserta = true;
                this.modalNilaiPesertaNIM = nim;
                this.modalNilaiLoading = true;
                this.fetchDataNilaiPeserta(nim);
            }
        },
        closeModalNilaiPeserta() {
            this.modalNilaiPeserta = false;
            this.modalNilaiPesertaNIM = "";
        },

        async fetchDataNilaiPeserta(nim) {
            try {
                const response = await fetch(`/dashboard/nilai-peserta/${nim}`);
                if (!response.ok)
                    throw new Error("Network response was not ok");

                const data = await response.json();

                if (!data.success) throw new Error(data.message);
                this.dataNilaiPeserta = data.data.skor;
                this.dataPeserta = data.data;
            } catch (error) {
                this.dataNilaiPeserta = null;

                // ✅ Show error toast
                toastr.error("Gagal mengambil data nilai peserta.", "Error");
            } finally {
                this.modalNilaiLoading = false;
            }
        },
    };
}
