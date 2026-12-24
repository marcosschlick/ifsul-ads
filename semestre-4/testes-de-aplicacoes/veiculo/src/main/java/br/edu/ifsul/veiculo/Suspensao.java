package br.edu.ifsul.veiculo;

public class Suspensao {
    private boolean estabilizada = true;

    public boolean isEstabilizada() {
        return estabilizada;
    }

    public void impactar() {
        this.estabilizada = false;
    }

    public void estabilizar() {
        this.estabilizada = true;
    }
}