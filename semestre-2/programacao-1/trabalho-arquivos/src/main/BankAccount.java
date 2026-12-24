package main;

public class BankAccount {

	private int accountNumber;
	private String accountHolder;
	private double bankBalance;

	public BankAccount() {
	}

	public BankAccount(int accountNumber, String accountHolder, double bankBalance) {
		super();
		this.accountNumber = accountNumber;
		this.accountHolder = accountHolder;
		this.bankBalance = bankBalance;
	}

	public int getAccountNumber() {
		return accountNumber;
	}

	public void setAccountNumber(int accountNumber) {
		this.accountNumber = accountNumber;
	}

	public String getAccountHolder() {
		return accountHolder;
	}

	public void setAccountHolder(String accountHolder) {
		this.accountHolder = accountHolder;
	}

	public double getBankBalance() {
		return bankBalance;
	}

	public void setBankBalance(double bankBalance) {
		this.bankBalance = bankBalance;
	}

	public void transferBalance(BankAccount receiver, double amount) {
		this.bankBalance -= amount;
		receiver.bankBalance += amount;
	}

	public void depositBalance(double amount) {
		this.bankBalance += amount;
	}

	public void withdrawBalance(double amount) {
		this.bankBalance -= amount;
	}

	public String getAccount() {
		String acc = "Conta: " + this.getAccountNumber() + "; Nome: " + this.getAccountHolder() + "; Saldo: "
				+ this.getBankBalance() + ";";
		System.out.println(acc);

		return acc;
	}

}
