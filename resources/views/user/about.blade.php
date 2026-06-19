@extends('layouts.app')

@section('title', 'About - Sadam Art')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-block">
                <div class="w-48 h-48 mx-auto mb-2 flex items-center justify-center">
                    <!-- Logo akan dimasukkan di sini -->
                    <img src="{{ asset('images/logo.png') }}" alt="Sadam Art Logo" class="w-48 h-48 object-contain">
                </div>
            </div>
        </div>

        <!-- Hero Image -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg">
                <div class="w-full h-64 flex items-center justify-center bg-gray-300">
                    <!-- Gambar furniture living room akan dimasukkan di sini -->
                    <img src="{{ asset('images/hero.jpeg') }}" alt="Furniture" class="w-full h-96 object-cover">

                </div>
            </div>
        </div>

        <!-- About Description -->
        <div class="max-w-4xl mx-auto mb-12">
            <div class="bg-[#CDC6BF] rounded-lg p-8 shadow-md">
                <p class="text-gray-800 leading-relaxed mb-4">
                    Sadam Art Meubel menghadirkan ruang yang hangat di bidang pembuatan dan
                    penjualan berbagai jenis meubel berkualitas tinggi dengan desain elegan dan
                    fungsional. Dikelola oleh pengrajin berpengalaman, kami berkomitmen memberikan
                    produk furniture terbaik yang menggabungkan keindahan estetika dengan kenyamanan
                    sehari-hari. Setiap karya yang dihasilkan oleh pengrajin berpengalaman memiliki
                    nilai seni yang tinggi.
                </p>
                <p class="text-gray-800 leading-relaxed">
                    Kami percaya bahwa furniture bukan sekadar perabot rumah, tetapi juga merupakan
                    art karena bisa menciptakan suasana yang nyaman dan indah untuk rumah atau ruang
                    kerja Anda. Dengan berbagai koleksi meja, kursi, lemari, dan aksesoris lainnya,
                    Sadam Art Meubel siap memenuhi berbagai selera dan kebutuhan desain ruangan.
                    Pelanggan kami memilih furniture kami karena kualitas bahan dan perhatian terhadap
                    detail dalam setiap produk.
                </p>
            </div>
        </div>

        <!-- Contact & Location Section -->
        <div id="contact" class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Address & Info -->
            <div class="bg-white rounded-lg p-6 shadow-md">
                <div class="flex items-start mb-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-[#502B1C] rounded-full flex items-center justify-center mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium">
                            Jalan Brigdend Sulotyo No 13, Sukarepo,<br>
                            Bojonegoro, Bojonegoro, Jawa Timur
                        </p>
                    </div>
                </div>

                <a href="https://maps.app.goo.gl/u35AumPEmYqQqpRZ7" target="_blank"
                    class="inline-flex items-center text-[#502B1C] font-medium hover:text-[#3d2015] transition duration-200 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"
                            clip-rule="evenodd" />
                    </svg>
                    Open In Google Maps
                </a>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">JAM OPERASIONAL</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">SENIN - SABTU</span>
                            <span class="text-gray-800 font-medium">07:00 - 17:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">MINGGU</span>
                            <span class="text-red-600 font-medium">LIBUR</span>
                        </div>
                        <br><h3 class="text-lg font-semibold text-gray-800 mb-3">Hubungi kami</h3><br>
                        <a href="https://wa.me/6281334336746" target="_blank"
                            class="flex items-center justify-center bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition duration-300 shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            <span class="font-medium">081334336746</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Google Maps Embed -->
            <div class="bg-white rounded-lg overflow-hidden shadow-md relative">
                <div id="map" class="w-full h-full min-h-[400px]">
                    <!-- Static Map Image sebagai placeholder -->
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.7161782777007!2d111.8802368749986!3d-7.1587755928457515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77818d6586df55%3A0x8ca6f141def8e589!2sSadam%20Art!5e0!3m2!1sid!2sid!4v1763270588060!5m2!1sid!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <!-- Overlay Click untuk redirect -->
                <div class="absolute inset-0 cursor-pointer group" onclick="openGoogleMaps()">
                    <div
                        class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-200">
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div
                            class="bg-white bg-opacity-0 group-hover:bg-opacity-95 px-6 py-3 rounded-lg shadow-lg transition-all duration-200 transform scale-0 group-hover:scale-100">
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#502B1C]" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <p class="text-gray-800 font-semibold">Klik untuk buka di Google Maps</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="max-w-4xl mx-auto mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">FAQ</h2>

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <button
                        class="faq-button w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition duration-200">
                        <span class="font-semibold text-gray-800">Apakah menerima custom furniture?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-600 transform transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-700">Ya, kami menerima pesanan custom furniture sesuai dengan kebutuhan dan
                            desain yang Anda inginkan. Silakan hubungi kami untuk konsultasi lebih lanjut.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <button
                        class="faq-button w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition duration-200">
                        <span class="font-semibold text-gray-800">Berapa lama waktu pengerjaan?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-600 transform transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-700">Waktu pengerjaan bervariasi tergantung kompleksitas produk. Untuk produk
                            standar biasanya 2-3 minggu, sedangkan untuk custom furniture bisa memakan waktu 4-6 minggu.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <button
                        class="faq-button w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition duration-200">
                        <span class="font-semibold text-gray-800">Apakah ada garansi produk?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-600 transform transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-700">Ya, semua produk kami dilengkapi dengan garansi selama 1 tahun untuk
                            kerusakan manufacturing. Garansi tidak berlaku untuk kerusakan akibat pemakaian yang tidak
                            wajar.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <button
                        class="faq-button w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition duration-200">
                        <span class="font-semibold text-gray-800">Apakah melayani pengiriman ke luar kota?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-600 transform transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-700">Ya, kami melayani pengiriman ke seluruh Indonesia. Biaya pengiriman akan
                            disesuaikan dengan jarak dan ukuran produk. Untuk area Bojonegoro dan sekitarnya, kami
                            menyediakan layanan antar gratis.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <button
                        class="faq-button w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition duration-200">
                        <span class="font-semibold text-gray-800">Metode pembayaran apa saja yang diterima?</span>
                        <svg class="faq-icon w-5 h-5 text-gray-600 transform transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-700">Kami menerima pembayaran melalui transfer bank, cash on delivery (COD)
                            untuk area Bojonegoro, dan cicilan untuk pembelian di atas nilai tertentu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openGoogleMaps() {
            // Koordinat atau alamat untuk Google Maps
            const address = "Jalan Brigdend Sulotyo No 13, Sukarepo, Bojonegoro, Jawa Timur";
            const url = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(address)}`;
            window.open(url, '_blank');
        }

        // FAQ Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const faqButtons = document.querySelectorAll('.faq-button');

            faqButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('.faq-icon');

                    // Toggle content
                    content.classList.toggle('hidden');

                    // Rotate icon
                    icon.classList.toggle('rotate-180');
                });
            });
        });
    </script>

    <style>
        /* Map Container Styles */
        #map {
            position: relative;
        }

        /* FAQ Styles */
        .faq-content {
            transition: max-height 0.3s ease;
        }

        .rotate-180 {
            transform: rotate(180deg);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            #map {
                min-height: 300px;
            }
        }
    </style>
@endsection
