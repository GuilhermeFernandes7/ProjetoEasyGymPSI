package com.example.easygymapp;

import android.content.Context;
import android.content.SharedPreferences;

/** Guarda em SharedPreferences o endereco do servidor e a sessao do utilizador. */
public class Prefs {
    private static final String FILE = "easygym_prefs";
    private static final String HOST = "host";
    private static final String PORT = "port";
    private static final String PATH = "path";
    private static final String TOKEN = "token";
    private static final String NOME = "nome";
    private static final String PERFIL_ID = "perfil_id";

    private final SharedPreferences sp;

    public Prefs(Context context) {
        sp = context.getApplicationContext().getSharedPreferences(FILE, Context.MODE_PRIVATE);
    }

    // ---- servidor (10.0.2.2 = o PC visto de dentro do emulador) ----
    public String getHost() { return sp.getString(HOST, "10.0.2.2"); }
    public String getPort() { return sp.getString(PORT, "80"); }
    public String getPath() { return sp.getString(PATH, "/ProjetoEasyGymPSI/EasyGymPSI/backend/web/api"); }

    public void saveServer(String host, String port, String path) {
        sp.edit().putString(HOST, host).putString(PORT, port).putString(PATH, path).apply();
    }

    /** Devolve http://host:porta/caminho, sem barra no fim. */
    public static String buildBaseUrl(String host, String port, String path) {
        if (!path.startsWith("/")) path = "/" + path;
        if (path.endsWith("/")) path = path.substring(0, path.length() - 1);
        return "http://" + host + ":" + port + path;
    }

    public String baseUrl() {
        return buildBaseUrl(getHost(), getPort(), getPath());
    }

    // ---- sessao ----
    public void saveSession(String token, String nome, int perfilId) {
        sp.edit().putString(TOKEN, token).putString(NOME, nome).putInt(PERFIL_ID, perfilId).apply();
    }

    public String getToken() { return sp.getString(TOKEN, null); }
    public String getNome() { return sp.getString(NOME, ""); }
    public int getPerfilId() { return sp.getInt(PERFIL_ID, 0); }

    public void clearSession() {
        sp.edit().remove(TOKEN).remove(NOME).remove(PERFIL_ID).apply();
    }
}