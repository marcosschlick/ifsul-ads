package main;

public class Main {

	public static void main(String[] args) {

		BankAccount acc1 = new BankAccount();
		acc1.setAccountHolder("Marcos Schlick");
		acc1.setAccountNumber(382343941);
		acc1.setBankBalance(1784.99);
		BankAccount acc2 = new BankAccount(54987610, "Sofia Moraes", 6734.99);
		BankAccount acc3 = new BankAccount(54987614, "Bruno Torre", 3794.99);
		BankAccount acc4 = new BankAccount(54987613, "William Meirelles", 5344.99);
		acc1.withdrawBalance(100);
		acc2.depositBalance(200);
		acc3.transferBalance(acc4, 20);

		acc1.getAccount();
		acc2.getAccount();

		CrudFiles cf = new CrudFiles();

		cf.writeAccount(acc1.getAccount());
		cf.writeAccount(acc1.getAccount());
		cf.writeAccount(acc2.getAccount());
		cf.writeAccount(acc3.getAccount());
		cf.writeAccount(acc4.getAccount());
		
		cf.printAccounts();
		
		System.out.println(cf.searchAccount(54987610));
		System.out.println(cf.searchAccount(54987669));

	}

}
