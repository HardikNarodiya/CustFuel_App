<template>
    <div>
        <!-- Display thumbnail image and open modal on click -->
        <div v-if="paymentImages && paymentImages.length > 0">
            <!-- <a @click="openModal(paymentImages)" class="undarline"> -->
            <!--   -->
            <!-- <img :src="'/relcon-tech/' + paymentImages[0]" class="img-responsive"
                    style="height: 40px; width: 100px;" alt="Preview Image" /> -->
            <!-- <strong>View Image</strong> -->
            <!-- </a> -->

            <a @click="openModal(paymentImages)" class="undarline" title="View File">
                <i v-if="getFirstFileType(paymentImages[0]) === 'image'" class="fas fa-image fa-lg"
                    style="color: #007bff"></i>
                <i v-else-if="getFirstFileType(paymentImages[0]) === 'pdf'" class="fas fa-file-pdf fa-lg"
                    style="color: #dc3545"></i>
                <i v-else class="fas fa-file-alt fa-lg" style="color: #6c757d"></i>
            </a>

        </div>
        <!-- <div v-else>
            No Image Available
        </div> -->
        <div v-else class="text-muted text-center">
            <i class="fas fa-file-image fa-2x" style="color: #adb5bd;" title="No Image Available"></i>
            <div style="font-size: 0.85rem;">No file available</div>
        </div>


        <!-- view image modal -->
        <div class="modal fade" id="viewimage1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">View File</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            @click="HideImagePopup()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="modalContent1">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Not is use -->

    </div>
</template>

<script>
export default {
    props: ["row"],
    data() {
        return {
            rowid: null,
            paymentImages: null,
            modalImage: [],  // To hold the current image to display in the modal
            loading: false,
            tempData: null

        };
    },
    mounted() {
        // Decode the JSON object
        if (this.row.Image) {
            this.rowid = this.row.id;
            var decodedData = JSON.parse(this.row.Image); //  row.Image is a JSON string
            this.paymentImages = decodedData.Payment_Img;
        }
    },
    methods: {
        openModal(imagedata) {
            this.modalImage = []; // Clear previous data
            this.modalImage = imagedata; // Assign new data

            let content = '';
            this.modalImage.forEach((file) => {
                const extension = file.split('.').pop().toUpperCase(); // Get the file extension

                if (extension === 'JPEG' || extension === 'JPG' || extension === 'PNG') {
                    content += `<a href="/relcon-tech/${file}"    target="_blank" title="Image"><img src="/relcon-tech/${file}"class="imagesize" onerror="this.onerror=null;this.src='/../../images/No_Image.jpg'" /></a>`;
                } else if (extension === 'PDF') {
                    content += `<a href="/relcon-tech/${file}"    target="_blank" title="Image"> <img  src="/relcon-tech/${file}"   class="imagesize" type="application/pdf"   onerror="this.onerror=null;this.src='/../../images/pdf.svg'" />`;
                }
            });

            document.getElementById('modalContent1').innerHTML = content; // Set the modal content dynamically
            $('#viewimage1').modal('show'); // Open the modal 
        },
        getFirstFileType(fileName) {
            if (!fileName) return '';
            const ext = fileName.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png'].includes(ext)) return 'image';
            if (ext === 'pdf') return 'pdf';
            return 'other';
        },
        HideImagePopup() {
            // Hide the modal
            $('#viewimage1').modal('hide');
        },
    },

};
</script>

<style scoped>
/* Optional: To style images inside modal */
.imagesize {
    margin: 0 12px 12px 0;
    float: left;
    height: 75px;
    width: 100px;
}
</style>
