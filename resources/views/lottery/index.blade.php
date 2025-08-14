<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Undian Doorprize</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        h3 {
            animation: bounceIn 1s ease;
        }

        #prizeImage {
            max-width: 300px;
            margin-top: 15px;
            display: none;
            position: relative;
            left: 50%;
            transform: translateX(-50%);
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            60% {
                transform: scale(1.2);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        #rollingCode {
            word-break: break-word;
        }

        .btn-pulse {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(255, 255, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        @media (max-width: 576px) {
            #prizeImage {
                max-width: 120px;
            }

            #rollingCode {
                font-size: 2rem;
            }

            .btn-lg {
                font-size: 1rem;
                padding: 10px 16px;
            }
        }
    </style>
</head>

<body
    @if ($background = setting('background_image')) style="background: url('{{ asset('storage/' . $background) }}') no-repeat center center; background-size: cover;" @endif>
    <div class="container mb-4 d-flex align-items-center justify-content-center position-relative">
        <!-- Logo kiri -->
        <img src="https://digivasi.com/assets/logo-BnkfsUWK.svg" alt="Logo Local"
            style="height:40px; position:absolute; left:0; top:0;">
        <!-- Judul tengah -->
        <h3 class="fw-bold text-center w-100">🎉 Undian Doorprize 🎉</h3>
    </div>
    <div class="container py-5 text-center">
        <h3 class="mb-4 text-white">🎉 Undian Doorprize 🎉</h3>
        <div class="row justify-content-center mb-4">
            <div class="col-md-4">
                <h4 id="prizeName" class="fw-bold">Memuat hadiah...</h4>
                <img id="prizeImage" src="" alt="Hadiah">
            </div>
        </div>
        <div class="my-5">
            <div id="rollingCode" class="display-3 fw-bold p-3" style="border: #ff3838 solid 5px; border-radius: 16px;">
                ___</div>
            @php
                $spinType = setting('spin_type', 'manual');
            @endphp
            <div class="mt-4">
                @if ($spinType === 'otomatis')
                    <button id="startBtn" class="btn btn-success btn-lg btn-pulse">🎬 Spin Now!</button>
                @else
                    <button id="startBtn" class="btn btn-success btn-lg me-2 btn-pulse">🎬 Start</button>
                    <button id="stopBtn" class="btn btn-danger btn-lg" disabled>⏹ Stop</button>
                @endif
            </div>
        </div>
    </div>

    <script>
        const coupons = @json($coupons);
        const spinType = "{{ setting('spin_type', 'manual') }}";
        const spinDuration = parseInt("{{ setting('spin_duration', 5000) }}");
        let rollingInterval;
        let selectedCoupon = null;
        let currentPrize = null;

        // Load current prize
        function loadCurrentPrize() {
            $.ajax({
                url: "{{ route('lottery.getCurrentPrize') }}",
                method: "GET",
                success: function(data) {
                    if (data.status === 'success' && data.prize) {
                        currentPrize = data.prize;
                        $('#prizeName').text(`${data.prize.name} (stok: ${data.prize.quantity})`);
                        let img = data.prize.image ? `{{ asset('storage') }}/${data.prize.image}` :
                            'https://placehold.co/800';
                        $('#prizeImage').attr('src', img).fadeIn();
                        $('#startBtn').prop('disabled', false).css('cursor', 'pointer');
                    } else {
                        $('#prizeName').text('Tidak ada hadiah tersedia');
                        $('#prizeImage').fadeOut();
                        $('#startBtn').prop('disabled', true).css('cursor', 'not-allowed');
                        $('#stopBtn').prop('disabled', true).css('cursor', 'not-allowed');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Gagal memuat hadiah.', 'error');
                }
            });
        }

        function handleSpinResult(data) {
            if (data.status === 'success') {
                selectedCoupon = data.coupon;
                $('#rollingCode').text(selectedCoupon.code);
                confetti({
                    particleCount: 150,
                    spread: 70,
                    origin: {
                        y: 0.6
                    }
                });
                Swal.fire({
                    title: '🎉 Selamat!',
                    html: `<b style="font-size:2rem;">${selectedCoupon.code}</b><br>${selectedCoupon.username || ''}`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Claim',
                    cancelButtonText: 'Reset',
                    confirmButtonColor: '#ff4d4d',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post("{{ route('lottery.claim') }}", {
                            coupon_id: selectedCoupon.id,
                            _token: "{{ csrf_token() }}"
                        }, function(claimData) {
                            if (claimData.status === 'success') {
                                Swal.fire('Sukses!', 'Hadiah berhasil diklaim!', 'success');
                                loadCurrentPrize();
                            } else Swal.fire('Gagal!', claimData.message, 'error');
                        });
                    } else {
                        $.post("{{ route('lottery.spin') }}", {
                            prize_id: currentPrize.id,
                            discard_coupon_id: selectedCoupon.id,
                            _token: "{{ csrf_token() }}"
                        }, function(discardData) {
                            if (discardData.status === 'success') $('#rollingCode').text('___');
                            else Swal.fire('Gagal!', discardData.message, 'error');
                        });
                    }
                });
            } else {
                Swal.fire('Gagal!', data.message, 'error');
            }
        }

        $(document).ready(function() {
            loadCurrentPrize();

            if (spinType === 'otomatis') {
                $('#stopBtn').hide();

                $('#startBtn').click(function() {
                    if (!currentPrize) return Swal.fire('Oops!', 'Tidak ada hadiah tersedia!', 'warning');

                    $(this).prop('disabled', true).css('cursor', 'not-allowed');
                    $('#rollingCode').text('...');
                    rollingInterval = setInterval(() => {
                        $('#rollingCode').text(coupons[Math.floor(Math.random() * coupons.length)]);
                    }, 80);

                    setTimeout(() => {
                        clearInterval(rollingInterval);
                        $.post("{{ route('lottery.spin') }}", {
                            prize_id: currentPrize.id,
                            _token: "{{ csrf_token() }}"
                        }, handleSpinResult).fail(() => Swal.fire('Error!',
                            'Terjadi kesalahan.', 'error'));

                        $(this).prop('disabled', false).css('cursor', 'pointer');
                    }, spinDuration);
                });
            } else {
                $('#stopBtn').prop('disabled', true).css('cursor', 'not-allowed').show();

                $('#startBtn').click(function() {
                    if (!currentPrize) return Swal.fire('Oops!', 'Tidak ada hadiah tersedia!', 'warning');
                    $(this).prop('disabled', true).css('cursor', 'not-allowed');
                    $('#stopBtn').prop('disabled', false).css('cursor', 'pointer');

                    rollingInterval = setInterval(() => {
                        $('#rollingCode').text(coupons[Math.floor(Math.random() * coupons.length)]);
                    }, 80);
                });

                $('#stopBtn').click(function() {
                    clearInterval(rollingInterval);
                    $(this).prop('disabled', true).css('cursor', 'not-allowed');
                    $('#startBtn').prop('disabled', false).css('cursor', 'pointer');

                    $.post("{{ route('lottery.spin') }}", {
                        prize_id: currentPrize.id,
                        _token: "{{ csrf_token() }}"
                    }, handleSpinResult).fail(() => Swal.fire('Error!', 'Terjadi kesalahan.', 'error'));
                });
            }
        });
    </script>

</body>

</html>
