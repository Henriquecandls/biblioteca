document.addEventListener('DOMContentLoaded', function () {

    const uploadButton = document.getElementById('upload_widget');

    if (!uploadButton) {
        return;
    }

    const cloudName = uploadButton.dataset.cloudName;
    const uploadPreset = uploadButton.dataset.uploadPreset;

    const imageInput = document.getElementById('img');
    const imagePreview = document.getElementById('image_preview');
    const uploadStatus = document.getElementById('upload_status');

    const widget = cloudinary.createUploadWidget(
        {
            cloudName: cloudName,
            uploadPreset: uploadPreset,

            sources: ['local', 'camera', 'url'],
            multiple: false,

            maxFileSize: 5000000,
            clientAllowedFormats: ['jpg', 'jpeg', 'png', 'webp']
        },

        function (error, result) {

            if (error) {
                uploadStatus.textContent = 'Erro ao carregar a imagem.';
                console.error(error);
                return;
            }

            if (result && result.event === 'success') {

                const imageUrl = result.info.secure_url;

                imageInput.value = imageUrl;

                imagePreview.innerHTML = '';

                const image = document.createElement('img');
                image.src = imageUrl;
                image.alt = 'Pré-visualização do livro';
                image.classList.add('imagem-preview');

                imagePreview.appendChild(image);

                uploadStatus.textContent = 'Imagem carregada com sucesso!';
            }
        }
    );

    uploadButton.addEventListener('click', function () {
        widget.open();
    });

});
