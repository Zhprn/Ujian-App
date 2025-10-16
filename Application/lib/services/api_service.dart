import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  final String _baseUrl = 'http://10.210.15.229:3000/api';
  // ganti ipv4 addres
  Future<Map<String, dynamic>?> login(String username, String password) async {
    final url = Uri.parse('$_baseUrl/login');
    try {
      final response = await http.post(
        url,
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'username': username,
          'password': password,
        }),
      );
      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        SharedPreferences prefs = await SharedPreferences.getInstance();
        await prefs.setString('token', data['data']['token']);
        await prefs.setString('username', data['data']['nama']);
        await prefs.setInt('siswa_id', data['data']['id']);
        return data;
      } else {
        return jsonDecode(response.body);
      }
    } catch (e) {
      return {'success': false, 'message': 'Koneksi gagal: Server tidak dapat dijangkau.'};
    }
  }

  Future<Map<String, dynamic>?> getMapelList() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');
    // if (token == null) return {'success': false, 'message': 'Token tidak ada.'};

    final url = Uri.parse('$_baseUrl/mapel');
    try {
      final response = await http.get(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token', // ✅ Kirim token
        },
      );
      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return {'success': false, 'message': 'Gagal mengambil data mata pelajaran.'};
      }
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan koneksi.'};
    }
  }


  Future<Map<String, dynamic>?> getMapelDetail(int mapelId) async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');
    if (token == null) return {'success': false, 'message': 'Token tidak ada. Silakan login kembali.'};

    final url = Uri.parse('$_baseUrl/mapel/$mapelId');
    try {
      final response = await http.get(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token',
        },
      );
      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return {'success': false, 'message': 'Gagal mengambil detail mapel. Status: ${response.statusCode}'};
      }
    } catch (e) {
      return {'success': false, 'message': 'Terjadi kesalahan koneksi.'};
    }
  }

  Future<Map<String, dynamic>?> startUjian(int mapelId, String token) async {
    final url = Uri.parse('$_baseUrl/ujian/start');
    SharedPreferences prefs = await SharedPreferences.getInstance();
    final userToken = prefs.getString('token');
    if (userToken == null) return null;

    try {
      final response = await http.post(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $userToken',
        },
        body: jsonEncode({
          'mapel_id': mapelId,
          'token': token,
        }),
      );

      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return jsonDecode(response.body);
      }
    } catch (e) {
      return {'success': false, 'message': 'Gagal memulai ujian. Periksa koneksi.'};
    }
  }

  Future<Map<String, dynamic>?> submitUjian(
      int siswaId, int mapelId, List<Map<String, dynamic>> jawaban) async {
    final url = Uri.parse('$_baseUrl/ujian/submit');
    SharedPreferences prefs = await SharedPreferences.getInstance();
    final userToken = prefs.getString('token');
    if (userToken == null) return null;

    try {
      final response = await http.post(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $userToken',
        },
        body: jsonEncode({
          'siswa_id': siswaId,
          'mapel_id': mapelId,
          'jawaban': jawaban,
        }),
      );

      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return jsonDecode(response.body);
      }
    } catch (e) {
      return {'success': false, 'message': 'Gagal mengirim ujian. Periksa koneksi.'};
    }
  }
  
  Future<void> logout() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    await prefs.remove('username');
    await prefs.remove('siswa_id');
  }
}