function initCkEditor(selector) {
    const {
        ClassicEditor,
        Essentials,
        Bold,
        Italic,
        Font,
        Paragraph
    } = CKEDITOR;

    if (!document.querySelector(selector)) return;

    ClassicEditor.create({
        attachTo: document.querySelector(selector),
        licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE4MTIwNjcxOTksImp0aSI6IjM1ZDg0Mzc1LTJlMTItNDcwMi05Y2NjLWI2OWJjOTAyMmM2MyIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiXSwiZmVhdHVyZXMiOlsiRFJVUCIsIkUyUCIsIkUyVyJdLCJyZW1vdmVGZWF0dXJlcyI6WyJQQiIsIlJGIiwiU0NIIiwiVENQIiwiVEwiLCJUQ1IiLCJJUiIsIlNVQSIsIkI2NEEiLCJMUCIsIkhFIiwiUkVEIiwiUEZPIiwiV0MiLCJGQVIiLCJCS00iLCJGUEgiLCJNUkUiXSwidmMiOiIzYzQ4MzczMCJ9.rQvyLvqaNqkuxCEw9jNu2g5P6uHcYVWPKNCkZrXiZExXgzOAkuXhKQScVHHwP95JaIpb38SEP_nFLAxBaIcgkw', // keep empty for free CDN
        plugins: [Essentials, Bold, Italic, Font, Paragraph],
        toolbar: [
            'undo', 'redo', '|', 'bold', 'italic', '|',
            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
        ]
    })
    .then(editor => {
        window[selector] = editor; // store instance
    })
    .catch(error => {
        console.error(error);
    });
}