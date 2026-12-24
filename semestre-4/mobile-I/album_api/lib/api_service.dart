import 'dart:convert';

import 'package:album_api/album.dart';
import 'package:http/http.dart' as http;

class ApiService {
  final String baseUrl = "https://jsonplaceholder.typicode.com/albums";

  // POST
  Future<Album?> create(Album album) async {
    final response = await http.post(
      Uri.parse(baseUrl),
      headers: {"Content-Type": "application/json"},
      body: jsonEncode(album.toMap()),
    );
    if (response.statusCode == 200) {
      dynamic body = jsonDecode(response.body);
      return Album.fromMap(body);
    }
    return null;
  }

  // GET BY ID
  Future<Album?> getById(int index) async {
    final response = await http.get(Uri.parse("$baseUrl/$index"));

    if (response.statusCode == 200) {
      dynamic body = jsonDecode(response.body);
      return Album.fromMap(body);
    } else {
      return null;
    }
  }

  // GET ALL
  Future<List<Album>> getAll() async {
    final response = await http.get(Uri.parse(baseUrl));

    if (response.statusCode == 200) {
      List<dynamic> body = jsonDecode(response.body);
      return body.map((dynamic item) {
        return Album.fromMap(item);
      }).toList();
    } else {
      return [];
    }
  }

  // PUT
  Future<Album?> update(Album album, int index) async {
    final response = await http.put(
      Uri.parse("$baseUrl/$index"),
      headers: {"Content-Type": "application/json"},
      body: jsonEncode(album.toMap()),
    );
    if (response.statusCode == 200) {
      dynamic body = jsonDecode(response.body);
      return Album.fromMap(body);
    }
    return null;
  }

  // DELETE
  Future<void> delele(int index) async {
    final response = await http.delete(Uri.parse("$baseUrl/$index"));
    if (response.statusCode == 200) {
      print("Registro apagado com sucesso");
    }
  }
}
