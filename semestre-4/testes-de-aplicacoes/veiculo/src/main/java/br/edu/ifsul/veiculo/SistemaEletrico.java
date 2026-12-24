package br.edu.ifsul.veiculo;

public class SistemaEletrico {
    private boolean funcional = true;
    private boolean partidaAtiva;

    public boolean isFuncional() {
        return funcional;
    }

    public void setFuncional(boolean funcional) {
        this.funcional = funcional;
    }

    public boolean isPartidaAtiva() {
        return partidaAtiva;
    }

    public void ativarPartida() {
        this.partidaAtiva = true;
    }

    public void desativarPartida() {
        this.partidaAtiva = false;
    }
}