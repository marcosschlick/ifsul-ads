package matematicaDiscreta;

import java.util.Scanner;

public class exercicio1 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite a quantidade total de eleitores de um município: ");
		int qEleitores = enter.nextInt();
		System.out.print("Digite a quantidade de votos nulos: ");
		int nulos = enter.nextInt();
		System.out.print("Digite a quantidade de votos brancos: ");
		int brancos = enter.nextInt();
		System.out.print("Digite a quantidade de votos válidos: ");
		int validos = enter.nextInt();
		System.out.println("Nulos equivalem à " + ((nulos * 100) / qEleitores) + "%, brancos equivalem à "
				+ ((brancos * 100) / qEleitores) + "% e válidos equivalem à " + ((validos * 100) / qEleitores) + "%.");
		enter.close();
	}
}
