package br.edu.ifsul.veiculo;


public class Painel {
    private boolean alertaCombustivel;
    private boolean luzPortaAberta;
    private int marchaAtual;
    private int rpm;
    private boolean beepAtivo;
    private boolean alertaPneuBaixaPressao;
    private boolean alertaPortaAberta;
    private boolean alertaEngateBloqueado;
    private boolean luzReAtiva;

    public void ativarAlertaCombustivel() {
        this.alertaCombustivel = true;
    }

    public void desativarAlertaCombustivel() {
        this.alertaCombustivel = false;
    }

    public void ativarLuzPortaAberta() {
        this.luzPortaAberta = true;
    }

    public void desativarLuzPortaAberta() {
        this.luzPortaAberta = false;
    }

    public void ativarBeep() {
        this.beepAtivo = true;
    }

    public void desativarBeep() {
        this.beepAtivo = false;
    }

    public void setMarchaAtual(int marcha) {
        this.marchaAtual = marcha;
    }

    public void setRpm(int rpm) {
        this.rpm = rpm;
    }

    public void ativarAlertaPneuBaixaPressao() {
        this.alertaPneuBaixaPressao = true;
    }

    public void ativarAlertaPortaAberta() {
        this.alertaPortaAberta = true;
    }

    public void ativarAlertaEngateBloqueado() {
        this.alertaEngateBloqueado = true;
    }

    public void ativarLuzRe() {
        this.luzReAtiva = true;
    }

    // Getters para asserts
    public boolean isAlertaCombustivelAtivo() { return alertaCombustivel; }
    public boolean isLuzPortaAbertaAtiva() { return luzPortaAberta; }
    public int getMarchaAtual() { return marchaAtual; }
    public int getRpm() { return rpm; }
    public boolean isBeepAtivo() { return beepAtivo; }
    public boolean isAlertaPneuBaixaPressaoAtivo() { return alertaPneuBaixaPressao; }
    public boolean isAlertaPortaAbertaAtivo() { return alertaPortaAberta; }
    public boolean isAlertaEngateBloqueadoAtivo() { return alertaEngateBloqueado; }
    public boolean isLuzReAtiva() { return luzReAtiva; }
}