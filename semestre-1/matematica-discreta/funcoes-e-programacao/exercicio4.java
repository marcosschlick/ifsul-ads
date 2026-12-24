package matematicaDiscreta;

import java.util.Scanner;

public class exercicio4 {
	public static void main(String[] args) {
		Scanner enter = new Scanner(System.in);
		System.out.print("Digite a quantidade de maçãs a serem compradas: ");
		int macas = enter.nextInt();
		if (macas < 12) {
			System.out.println("O valor à ser pago é " + macas * 1.3);
		} else {
			System.out.println("O valor à ser pago é " + macas * 1);
		}
		enter.close();
	}
}
