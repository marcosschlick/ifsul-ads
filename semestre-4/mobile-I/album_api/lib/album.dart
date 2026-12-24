class Album {
  int userId;
  int id;
  String title;

  Album({required this.userId, required this.id, required this.title});

  // from map
  factory Album.fromMap(Map<String, dynamic> map) {
    return Album(userId: map['userId'], id: map['id'], title: map['title']);
  }

  // to map
  Map<String, dynamic> toMap() {
    return {'userId': userId, 'id': id, 'title': title};
  }
}
