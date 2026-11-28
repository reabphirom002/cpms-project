document.addEventListener('DOMContentLoaded', function() {
    // ជ្រើសរើសយកតំណប្តូរភាសាទាំងអស់
    const langLinks = document.querySelectorAll('a.lang-link');

    langLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            // ១. រារាំង Browser មិនឱ្យផ្ទុកទំព័រឡើងវិញតាមវិធីធម្មតា
            event.preventDefault();

            // ២. យក URL ពីតំណដែលបានចុច
            const switchUrl = this.getAttribute('href');

            // ៣. បញ្ជូនសំណើទៅ Server នៅពីក្រោយឆាក (AJAX)
            fetch(switchUrl)
                .then(response => response.json()) // រំពឹងថា Server នឹងឆ្លើយតបជាទម្រង់ JSON
                .then(data => {
                    // ៤. ត្រួតពិនិត្យមើលថាតើការប្តូរភាសាបានជោគជ័យដែរឬទេ
                    if (data.success) {
                        // ៥. បង្ខំឱ្យទំព័របច្ចុប្បន្នផ្ទុកមាតិកាឡើងវិញ ដើម្បីបង្ហាញភាសាថ្មី
                        location.reload();
                    } else {
                        // ករណីមានបញ្ហា (ស្រេចចិត្ត)
                        console.error('Language switch failed.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    });
});