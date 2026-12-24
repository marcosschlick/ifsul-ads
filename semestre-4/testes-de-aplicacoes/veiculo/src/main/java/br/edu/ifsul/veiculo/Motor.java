package br.edu.ifsul.veiculo;


public class Motor {
    private boolean ligado;
    private int rpm;

    public void ligar() {
        this.ligado = true;
        this.rpm = 800;
    }

    public void desligar() {
        this.ligado = false;
        this.rpm = 0;
    }

    public boolean isLigado() {
        return ligado;
    }

    public int getRpm() {
        return rpm;
    }

    public void setRpm(int rpm) {
        this.rpm = rpm;
    }

    public void aumentarRpm(int incremento) {
        this.rpm += incremento;
    }

    public void reduzirRpm(int decremento) {
        this.rpm = Math.max(0, this.rpm - decremento);
    }
}