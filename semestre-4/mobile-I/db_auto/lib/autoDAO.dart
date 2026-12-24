import 'package:db_auto/DatabaseHelper.dart';
import 'package:db_auto/auto.dart';

class Autodao {
  final Databasehelper _databasehelper = Databasehelper();
  // insert
  Future<void> addAuto(Auto auto) async {
    final db = await _databasehelper.database;
    db.insert("autos", auto.toMap());
  }

  // update
  Future<void> updateAuto(Auto auto) async {
    final db = await _databasehelper.database;
    db.update("autos", auto.toMap(), where: "id = ?", whereArgs: [auto.id]);
  }

  // delete
  Future<void> deleteAuto(Auto auto) async {
    final db = await _databasehelper.database;
    db.delete("autos", where: "id = ?", whereArgs: [auto.id]);
  }

  // select
  Future<List<Auto>> getAuto() async {
    final db = await _databasehelper.database;
    final List<Map<String, dynamic>> maps = await db.query('autos');

    return List.generate(maps.length, (index) {
      return Auto.fromMap(maps[index]);
    });
  }
}
