import 'package:flutter/material.dart';
import 'package:app_ujian/services/api_service.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:async';
import 'dart:math';
import 'package:flutter/services.dart';

class UjianScreen extends StatefulWidget {
  final int mapelId;
  final String token;
  final int durasi;

  const UjianScreen({
    super.key,
    required this.mapelId,
    required this.token,
    required this.durasi,
  });

  @override
  State<UjianScreen> createState() => _UjianScreenState();
}

class _UjianScreenState extends State<UjianScreen> with WidgetsBindingObserver {
  final ApiService _apiService = ApiService();
  List _soalList = [];
  bool _isLoading = true;
  String? _error;
  int _currentSoalIndex = 0;
  final Map<int, String> _jawabanSiswa = {};
  final Map<int, bool> _raguRagu = {};
  final Map<int, List> _shuffledOptions = {};

  late Timer _timer;
  late int _start;
  String _formattedTime = '';

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this); // Pantau lifecycle
    _start = widget.durasi * 60;
    _formattedTime = _getFormattedTime();
    _startTimer();
    _fetchSoal();

    // Kunci orientasi agar tidak bisa rotasi
    SystemChrome.setPreferredOrientations([
      DeviceOrientation.portraitUp,
    ]);
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    _timer.cancel();
    SystemChrome.setPreferredOrientations(DeviceOrientation.values);
    super.dispose();
  }

  // Pantau jika user keluar dari aplikasi (Home, Recent Apps)
  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.paused) {
      _showWarningDialog(
        'Keluar dari aplikasi tidak diperbolehkan selama ujian berlangsung!',
      );
    }
  }

  void _showWarningDialog(String message) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => AlertDialog(
        title: const Text('Peringatan'),
        content: Text(message),
        actions: [
          TextButton(
            onPressed: () {
              Navigator.of(context).pop();
            },
            child: const Text('Kembali ke Ujian'),
          ),
        ],
      ),
    );
  }

  void _startTimer() {
    _timer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (_start < 1) {
        timer.cancel();
        _submitUjian();
      } else {
        setState(() {
          _start--;
          _formattedTime = _getFormattedTime();
        });
      }
    });
  }

  String _getFormattedTime() {
    final minutes = _start ~/ 60;
    final seconds = _start % 60;
    return '${minutes.toString().padLeft(2, '0')}:${seconds.toString().padLeft(2, '0')}';
  }

  Future<void> _fetchSoal() async {
    try {
      final response = await _apiService.startUjian(widget.mapelId, widget.token);
      if (mounted) {
        if (response != null && response['success']) {
          setState(() {
            _soalList = response['data'];
            _isLoading = false;
          });
        } else {
          setState(() {
            _error = response?['message'];
            _isLoading = false;
          });
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = 'Terjadi kesalahan: $e';
          _isLoading = false;
        });
      }
    }
  }

  List<MapEntry> _getShuffledOptions(int soalIndex) {
    if (_shuffledOptions.containsKey(soalIndex)) {
      return _shuffledOptions[soalIndex]!.cast<MapEntry>();
    }
    final soal = _soalList[soalIndex];
    final options = [
      MapEntry('a', soal['opsi_a']),
      MapEntry('b', soal['opsi_b']),
      MapEntry('c', soal['opsi_c']),
      MapEntry('d', soal['opsi_d']),
    ];
    options.shuffle(Random());
    _shuffledOptions[soalIndex] = options;
    return options.cast<MapEntry>();
  }

  void _submitUjian() async {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => const Center(child: CircularProgressIndicator()),
    );

    SharedPreferences prefs = await SharedPreferences.getInstance();
    final siswaId = prefs.getInt('siswa_id');
    if (siswaId == null) {
      if (mounted) Navigator.of(context).pop();
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('ID siswa tidak ditemukan. Silakan login ulang.')),
      );
      return;
    }

    List<Map<String, dynamic>> jawaban = [];
    for (var soal in _soalList) {
      final soalId = soal['id'];
      jawaban.add({
        'soal_id': soalId,
        'jawaban_siswa': _jawabanSiswa[soalId] ?? '',
        'ragu_ragu': _raguRagu[soalId] ?? false,
      });
    }

    final response = await _apiService.submitUjian(siswaId, widget.mapelId, jawaban);

    if (mounted) {
      Navigator.of(context).pop();
      if (response != null && response['success']) {
        final data = response['data'];
        showDialog(
          context: context,
          builder: (context) => AlertDialog(
            title: const Text('Ujian Selesai!'),
            content: Text(
                'Skor Anda: ${data['skor']}\n'
                'Benar: ${data['benar']}\n'
                'Salah: ${data['salah']}\n'
                'Kosong: ${data['kosong']}'),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.of(context).pop();
                  Navigator.of(context).pop();
                },
                child: const Text('OK'),
              ),
            ],
          ),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(response?['message'] ?? 'Gagal mengirim ujian.')),
        );
      }
    }
  }

  bool _isAnswered(int soalIndex) {
    return _jawabanSiswa.containsKey(_soalList[soalIndex]['id']);
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }
    if (_error != null) {
      return Scaffold(
        body: Center(child: Text('Error: $_error')),
      );
    }
    if (_soalList.isEmpty) {
      return const Scaffold(
        body: Center(child: Text('Tidak ada soal yang tersedia.')),
      );
    }

    final currentSoal = _soalList[_currentSoalIndex];
    final options = _getShuffledOptions(_currentSoalIndex);

    // Tambahkan WillPopScope untuk blokir tombol back
    return WillPopScope(
      onWillPop: () async {
        _showWarningDialog('Keluar dari ujian tidak diperbolehkan!');
        return false;
      },
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Ujian Online'),
          backgroundColor: const Color(0xFF4C2A85),
          automaticallyImplyLeading: false,
          actions: [
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16.0),
              child: Center(
                child: Text(
                  _formattedTime,
                  style: const TextStyle(color: Colors.white, fontSize: 18),
                ),
              ),
            ),
          ],
        ),
        body: Padding(
          padding: const EdgeInsets.all(16.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                'Questions ${_currentSoalIndex + 1} of ${_soalList.length}',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              Text(
                currentSoal['pertanyaan'],
                style: const TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 24),
              Expanded(
                child: ListView.builder(
                  itemCount: options.length,
                  itemBuilder: (context, index) {
                    final optionKey = options[index].key;
                    final optionValue = options[index].value;
                    final isSelected = _jawabanSiswa[_soalList[_currentSoalIndex]['id']] == optionKey;

                    return _buildOptionCard(
                      text: optionValue,
                      label: String.fromCharCode(65 + index),
                      isSelected: isSelected,
                      onTap: () {
                        setState(() {
                          _jawabanSiswa[_soalList[_currentSoalIndex]['id']] = optionKey;
                        });
                      },
                    );
                  },
                ),
              ),
              const SizedBox(height: 20),
              _buildNavigationButtons(),
            ],
          ),
        ),
        bottomNavigationBar: _buildBottomNavigationBar(),
      ),
    );
  }

  Widget _buildOptionCard({required String text, required String label, required bool isSelected, required VoidCallback onTap}) {
    return InkWell(
      onTap: onTap,
      child: Card(
        color: isSelected ? const Color(0xFFE0BBE4) : Colors.white,
        elevation: isSelected ? 4 : 1,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(10),
          side: isSelected ? const BorderSide(color: Color(0xFF957DAD), width: 2) : BorderSide.none,
        ),
        child: Padding(
          padding: const EdgeInsets.symmetric(vertical: 16, horizontal: 20),
          child: Row(
            children: [
              Container(
                width: 30,
                height: 30,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: isSelected ? const Color(0xFF6B4E78) : Colors.grey[200],
                ),
                child: Center(
                  child: Text(
                    label,
                    style: TextStyle(
                      color: isSelected ? Colors.white : Colors.black,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Text(text),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildNavigationButtons() {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceAround,
      children: [
        if (_currentSoalIndex > 0)
          ElevatedButton(
            onPressed: () {
              setState(() {
                _currentSoalIndex--;
              });
            },
            child: const Text('Previous'),
          ),
        ElevatedButton(
          onPressed: () {
            final soalId = _soalList[_currentSoalIndex]['id'];
            setState(() {
              _raguRagu[soalId] = !(_raguRagu[soalId] ?? false);
            });
          },
          style: ElevatedButton.styleFrom(
            backgroundColor: (_raguRagu[_soalList[_currentSoalIndex]['id']] ?? false)
                ? Colors.yellow
                : Colors.grey,
          ),
          child: const Text('Ragu-ragu'),
        ),
        if (_currentSoalIndex < _soalList.length - 1)
          ElevatedButton(
            onPressed: () {
              setState(() {
                _currentSoalIndex++;
              });
            },
            child: const Text('Next'),
          )
        else
          ElevatedButton(
            onPressed: _submitUjian,
            child: const Text('Submit'),
          ),
      ],
    );
  }

  Widget _buildBottomNavigationBar() {
    return BottomAppBar(
      color: Colors.white,
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          IconButton(
            icon: const Icon(Icons.list),
            onPressed: _showSoalNumberModal,
          ),
          const Text('Nomor Soal'),
        ],
      ),
    );
  }

  void _showSoalNumberModal() {
    showModalBottomSheet(
      context: context,
      builder: (BuildContext context) {
        return GridView.builder(
          padding: const EdgeInsets.all(16),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 5,
            childAspectRatio: 1,
            crossAxisSpacing: 10,
            mainAxisSpacing: 10,
          ),
          itemCount: _soalList.length,
          itemBuilder: (context, index) {
            final isAnswered = _isAnswered(index);
            final isCurrent = index == _currentSoalIndex;
            final isDoubtful = _raguRagu[_soalList[index]['id']] ?? false;
            return InkWell(
              onTap: () {
                setState(() {
                  _currentSoalIndex = index;
                  Navigator.pop(context);
                });
              },
              child: Container(
                decoration: BoxDecoration(
                  color: isCurrent ? Colors.blue : isDoubtful ? Colors.orange : isAnswered ? Colors.green : Colors.grey,
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Center(
                  child: Text(
                    (index + 1).toString(),
                    style: TextStyle(color: isCurrent || isAnswered || isDoubtful ? Colors.white : Colors.black),
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }
}
